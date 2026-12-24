<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Supplier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportLorentBdProducts extends Command
{
    protected $signature = 'products:import-lorentbd
                            {--limit=0 : Max products to import (0 = all)}
                            {--dry-run : Only show what would be imported}
                            {--force : Update existing products by SKU}
                            {--clear : Delete all existing products & categories before import}';

    protected $description = 'Import categories (with subcategories) and all products from lorentbd.com';

    private string $base = 'https://lorentbd.com';

    /** @var array<int, int> remote category id => local category id */
    private array $catMap = [];

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $dry = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        if ($this->option('clear') && ! $dry) {
            $this->call('products:clear', ['--force' => true]);
        }

        $this->info('Importing categories & subcategories from lorentbd.com ...');
        $this->importCategories($dry);

        $supplierId = null;
        if (! $dry) {
            $supplier = Supplier::firstOrCreate(
                ['name' => 'LorentBD'],
                [
                    'address' => 'lorentbd.com',
                    'notes' => 'Products imported from Lorent BD.',
                    'is_active' => true,
                ]
            );
            $supplierId = $supplier->id;
            $this->info("Supplier: LorentBD (ID {$supplierId})");
        }

        $this->info('Fetching products ...');
        $listed = $this->fetchAllProducts();
        $this->info('Found '.count($listed).' products');

        if ($limit > 0) {
            $listed = array_slice($listed, 0, $limit);
        }

        $imported = $updated = $skipped = $failed = 0;

        foreach ($listed as $i => $row) {
            $this->line(sprintf('[%d/%d] %s', $i + 1, count($listed), $row['slug'] ?? ''));

            try {
                $d = $this->normalizeProduct($row);
            } catch (\Throwable $e) {
                $this->error('  '.$e->getMessage());
                $failed++;
                continue;
            }

            if ($d['name'] === '' || $d['price'] <= 0) {
                $this->warn('  no usable name/price');
                $failed++;
                continue;
            }

            $existing = Product::where('sku', $d['sku'])->first();
            if ($existing && ! $force) {
                $skipped++;
                $this->line('  skip (exists)');
                continue;
            }

            if ($dry) {
                $this->line(sprintf(
                    '  [DRY] %s | ৳%s | cat: %s | imgs: %d | sizes: %s',
                    Str::limit($d['name'], 40),
                    number_format($d['price']),
                    $d['category_label'] ?? '—',
                    count($d['images']),
                    $d['sizes'] ? implode(',', $d['sizes']) : '—'
                ));
                $imported++;
                continue;
            }

            $categoryId = $d['category_id'];

            $uniqueSlug = $d['slug'];
            $baseSlug = $uniqueSlug;
            $n = 1;
            while (Product::where('slug', $uniqueSlug)->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))->exists()) {
                $uniqueSlug = $baseSlug.'-'.$n++;
            }

            $payload = [
                'category_id' => $categoryId,
                'brand_id' => null,
                'supplier_id' => $supplierId,
                'name' => Str::limit($d['name'], 240, ''),
                'slug' => $uniqueSlug,
                'short_description' => $d['short'] ? Str::limit(strip_tags($d['short']), 500, '') : null,
                'description' => $d['description'],
                'price' => $d['price'],
                'compare_price' => $d['compare'],
                'sku' => $d['sku'],
                'stock' => 50,
                'track_inventory' => true,
                'status' => 'active',
                'is_featured' => false,
                'is_new' => true,
                'is_cod' => true,
                'is_free_delivery' => false,
                'is_returnable' => true,
                'tags' => $d['tags'] ?? null,
                'meta_title' => Str::limit($d['name'], 240, ''),
            ];

            if ($existing) {
                $existing->update($payload);
                $product = $existing;
                $product->images()->delete();
                $product->variants()->delete();
                $updated++;
            } else {
                $product = Product::create($payload);
                $imported++;
            }

            foreach ($d['images'] as $order => $src) {
                if ($src) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $src,
                        'sort_order' => $order,
                    ]);
                }
            }

            foreach ($d['sizes'] as $order => $size) {
                if ($size === '') {
                    continue;
                }
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'sku' => $d['sku'].'-'.Str::slug($size),
                    'price' => $d['price'],
                    'stock' => 20,
                    'sort_order' => $order,
                ]);
            }

            $this->info(sprintf(
                '  ✓ %s — ৳%s%s',
                Str::limit($d['name'], 45),
                number_format($d['price']),
                $d['compare'] ? ' / was ৳'.number_format($d['compare']) : ''
            ));
        }

        $this->newLine();
        $this->info("Done. Categories mapped: ".count($this->catMap)." | Imported: {$imported}, Updated: {$updated}, Skipped: {$skipped}, Failed: {$failed}");

        if ($dry) {
            $this->warn('Dry-run only — no database changes.');
        }

        return self::SUCCESS;
    }

    private function importCategories(bool $dry): void
    {
        $response = Http::timeout(60)
            ->withHeaders(['Accept' => 'application/json', 'User-Agent' => 'LorentImporter/1.0'])
            ->get($this->base.'/wp-json/wp/v2/product_cat', [
                'per_page' => 100,
                '_fields' => 'id,name,slug,parent,count',
            ]);

        if (! $response->successful()) {
            $this->error('Failed to fetch categories: HTTP '.$response->status());
            return;
        }

        $remote = $response->json();
        if (! is_array($remote)) {
            $this->error('Invalid categories response');
            return;
        }

        // Sort so parents come before children (topological by parent)
        usort($remote, function ($a, $b) {
            return ($a['parent'] ?? 0) <=> ($b['parent'] ?? 0);
        });

        $created = 0;
        $existing = 0;

        // Process in multiple passes until all parents resolved
        $remaining = $remote;
        $maxPasses = 5;

        for ($pass = 0; $pass < $maxPasses && $remaining !== []; $pass++) {
            $next = [];
            foreach ($remaining as $c) {
                $remoteId = (int) ($c['id'] ?? 0);
                $parentRemote = (int) ($c['parent'] ?? 0);
                $name = html_entity_decode(trim((string) ($c['name'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $slug = (string) ($c['slug'] ?? Str::slug($name));

                if ($name === '' || $slug === '' || $slug === 'uncategorized') {
                    continue;
                }

                // Clean slug mapping
                $slug = $this->normalizeCategorySlug($slug, $name);

                $parentId = null;
                if ($parentRemote > 0) {
                    if (! isset($this->catMap[$parentRemote])) {
                        $next[] = $c;
                        continue; // parent not ready yet
                    }
                    $parentId = $this->catMap[$parentRemote];
                }

                if ($dry) {
                    $this->line(sprintf('  [DRY] cat: %s (slug=%s, parent=%s)', $name, $slug, $parentId ?? 'root'));
                    $this->catMap[$remoteId] = 0; // placeholder
                    $created++;
                    continue;
                }

                $local = Category::query()
                    ->where('slug', $slug)
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                    ->first();

                if ($local) {
                    // Update parent if needed
                    if ($parentId && $local->parent_id != $parentId) {
                        $local->update(['parent_id' => $parentId]);
                    }
                    $this->catMap[$remoteId] = $local->id;
                    $existing++;
                } else {
                    $local = Category::create([
                        'parent_id' => $parentId,
                        'name' => Str::limit($name, 120, ''),
                        'slug' => Str::limit($slug, 120, ''),
                        'is_active' => true,
                        'show_on_home' => $parentId === null && in_array($slug, ['men', 'women', 'accessories'], true),
                        'show_in_menu' => true,
                        'sort_order' => $this->categorySortOrder($slug, $parentId === null),
                    ]);
                    $this->catMap[$remoteId] = $local->id;
                    $created++;
                    $this->line("  + {$name} (slug={$slug})".($parentId ? " → parent #{$parentId}" : ' [root]'));
                }
            }
            $remaining = $next;
        }

        $this->info("Categories: created {$created}, existing {$existing}, mapped ".count($this->catMap));
    }

    private function normalizeCategorySlug(string $slug, string $name): string
    {
        $map = [
            'cat-women' => 'women',
            'cat-men' => 'men',
            'cat-accessories' => 'accessories',
            'cat-kids' => 'kids',
            'mens-belts' => 'belts',
            'mens-panjabi' => 'panjabi',
            'polo-shirts-men' => 'polo-shirts',
            't-shirts-men' => 't-shirts',
            'man-wallet' => 'wallets',
            'mens-wallet' => 'wallets',
            'men-wallet' => 'wallets',
            'jackets-men' => 'jackets',
            'jeans-men' => 'jeans',
            'pullovers-men' => 'pullovers',
            'shorts-men' => 'shorts',
            'sportswear-men' => 'sportswear',
            'suits-men' => 'suits',
            'sweatshirts-men' => 'sweatshirts',
            'trousers-men' => 'trousers',
            'underwears-men' => 'underwears',
            'bikini-women' => 'bikini',
            'coats-women' => 'coats',
            'dresses-women' => 'dresses',
            'hoddies-women' => 'hoodies',
            'jeans-women' => 'jeans',
            'lingerie-women' => 'lingerie',
            'pakistani-dress' => 'pakistani-dress',
            'shirts-women' => 'shirts',
            'skirts-women' => 'skirts',
            'sportswear-women' => 'sportswear',
            'sweatshirts-women' => 'sweatshirts',
            't-shirts-women' => 't-shirts',
            'tops-women' => 'tops',
        ];

        return $map[$slug] ?? $slug;
    }

    private function categorySortOrder(string $slug, bool $isRoot): int
    {
        if (! $isRoot) {
            return 50;
        }

        return match ($slug) {
            'men' => 10,
            'women' => 20,
            'accessories' => 30,
            'kids' => 40,
            'shoes' => 50,
            default => 60,
        };
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function fetchAllProducts(): array
    {
        $all = [];
        $page = 1;

        while (true) {
            $response = Http::timeout(60)
                ->withHeaders(['Accept' => 'application/json', 'User-Agent' => 'LorentImporter/1.0'])
                ->get($this->base.'/wp-json/wc/store/products', [
                    'per_page' => 100,
                    'page' => $page,
                ]);

            if (! $response->successful()) {
                $this->error('API page '.$page.' failed: HTTP '.$response->status());
                break;
            }

            $batch = $response->json();
            if (! is_array($batch) || $batch === []) {
                break;
            }

            $all = array_merge($all, $batch);
            $this->line("  page {$page}: ".count($batch).' items');

            if (count($batch) < 100) {
                break;
            }
            $page++;
            if ($page > 20) {
                break;
            }
        }

        return $all;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{name:string,slug:string,sku:string,price:float,compare:?float,category_id:?int,category_label:?string,short:?string,description:?string,images:list<string>,sizes:list<string>}
     */
    private function normalizeProduct(array $row): array
    {
        $name = trim(html_entity_decode((string) ($row['name'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $slug = (string) ($row['slug'] ?? Str::slug($name));
        $sku = (string) ($row['sku'] ?? '');
        $sku = $sku === '' ? 'LB-'.strtoupper(Str::slug($slug, '')) : 'LB-'.$sku;
        if (strlen($sku) > 60) {
            $sku = 'LB-'.substr(md5($slug), 0, 12);
        }

        $prices = $row['prices'] ?? [];
        $div = 10 ** max(0, (int) ($prices['currency_minor_unit'] ?? 2));
        $price = ((float) ($prices['price'] ?? 0)) / $div;
        $reg = ((float) ($prices['regular_price'] ?? 0)) / $div;
        $compare = $reg > $price ? $reg : null;

        // Prefer the most specific (deepest / non-root) category
        $categoryId = null;
        $categoryLabel = null;
        $cats = $row['categories'] ?? [];
        $bestRemoteId = null;
        $bestDepth = -1;

        foreach ($cats as $c) {
            $remoteId = (int) ($c['id'] ?? 0);
            $cName = html_entity_decode((string) ($c['name'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $cSlug = (string) ($c['slug'] ?? '');

            if (in_array(mb_strtolower($cName), ['uncategorized'], true)) {
                continue;
            }

            // Depth preference: subcategory > root
            $depth = 0;
            if (isset($this->catMap[$remoteId])) {
                $local = Category::find($this->catMap[$remoteId]);
                if ($local && $local->parent_id) {
                    $depth = 1;
                }
            } elseif (! in_array(mb_strtolower($cName), ['men', 'women', 'accessories', 'kids', 'shoes'], true)) {
                $depth = 1;
            }

            if ($depth > $bestDepth || ($depth === $bestDepth && $bestRemoteId === null)) {
                $bestDepth = $depth;
                $bestRemoteId = $remoteId;
                $categoryLabel = $cName;
            }
        }

        if ($bestRemoteId !== null && isset($this->catMap[$bestRemoteId])) {
            $categoryId = $this->catMap[$bestRemoteId];
        } elseif ($categoryLabel) {
            // Fallback: resolve by name/slug if map missed it
            $categoryId = $this->resolveCategoryFallback($categoryLabel, null);
        }

        $images = [];
        foreach ($row['images'] ?? [] as $img) {
            $src = $img['src'] ?? null;
            if (is_string($src) && $src !== '') {
                $images[] = $src;
            }
        }

        $sizes = [];
        foreach ($row['attributes'] ?? [] as $attr) {
            if (! str_contains(mb_strtolower((string) ($attr['name'] ?? '')), 'size')) {
                continue;
            }
            foreach ($attr['terms'] ?? [] as $term) {
                $t = trim((string) ($term['name'] ?? $term['slug'] ?? ''));
                if ($t !== '' && ! in_array($t, $sizes, true)) {
                    $sizes[] = $t;
                }
            }
        }

        $short = trim((string) ($row['short_description'] ?? '')) ?: null;
        $description = trim((string) ($row['description'] ?? '')) ?: null;

        // Extra attributes → tags (color, fabric, etc.)
        $tags = [];
        foreach ($row['attributes'] ?? [] as $attr) {
            $attrName = mb_strtolower((string) ($attr['name'] ?? ''));
            if (str_contains($attrName, 'size')) {
                continue;
            }
            foreach ($attr['terms'] ?? [] as $term) {
                $t = trim((string) ($term['name'] ?? ''));
                if ($t !== '' && ! in_array($t, $tags, true)) {
                    $tags[] = $t;
                }
            }
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'sku' => $sku,
            'price' => $price,
            'compare' => $compare,
            'category_id' => $categoryId,
            'category_label' => $categoryLabel,
            'short' => $short,
            'description' => $description,
            'images' => $images,
            'sizes' => $sizes,
            'tags' => $tags ? implode(', ', $tags) : null,
        ];
    }

    private function resolveCategoryFallback(?string $name, ?string $slug): ?int
    {
        if (! $name && ! $slug) {
            return null;
        }
        $slug = $slug ?: Str::slug((string) $name);
        $slug = $this->normalizeCategorySlug($slug, (string) $name);

        $existing = Category::query()
            ->where('slug', $slug)
            ->orWhereRaw('LOWER(name) = ?', [mb_strtolower((string) $name)])
            ->first();

        return $existing?->id;
    }
}
