<?php

namespace App\Http\Controllers\Frontend\Concerns;

use App\Models\Category;
use App\Models\FlashDeal;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

trait ListsProducts
{
    /**
     * Filtered, sorted and paginated product listing for /shop and leaf category pages.
     */
    private function ProductListing(Request $request, ?Category $category = null): View|JsonResponse
    {
        $scope = fn (): Builder => Product::active()
            ->when($category, fn (Builder $q) => $q->inCategory($category->id));

        $search = trim((string) $request->query('q', ''));
        $brands = array_filter((array) $request->query('brand', []), 'is_string');
        $colors = array_filter((array) $request->query('color', []), 'is_string');
        $sizes = array_filter((array) $request->query('size', []), 'is_string');
        $min = $request->query('min') !== null && $request->query('min') !== '' ? max(0, (float) $request->query('min')) : null;
        $max = $request->query('max') !== null && $request->query('max') !== '' ? max(0, (float) $request->query('max')) : null;
        match ($request->query('price')) {
            'u2000' => $max = 2000.0,
            'm2000' => [$min, $max] = [2000.0, 5000.0],
            'o5000' => $min = 5000.0,
            default => null,
        };
        $sort = in_array($request->query('sort'), ['new', 'pop', 'lo', 'hi'], true) ? $request->query('sort') : 'new';
        $onSale = $request->boolean('onsale');
        $newIn = $request->boolean('new');
        $inStock = $request->boolean('instock');
        $freeDelivery = $request->boolean('freedel');

        $products = $scope()
            ->with(['images', 'variants', 'category', 'brand'])
            ->when($search !== '', fn (Builder $q) => $q->matchingName($search))
            ->when($brands, fn (Builder $q) => $q->whereHas('brand', fn (Builder $b) => $b->whereIn('slug', $brands)))
            ->when($colors || $sizes, fn (Builder $q) => $q->whereHas('variants', function (Builder $v) use ($colors, $sizes) {
                $v->when($colors, fn (Builder $x) => $x->whereIn('color', $colors))
                    ->when($sizes, fn (Builder $x) => $x->whereIn('size', $sizes));
            }))
            ->when($min !== null, fn (Builder $q) => $q->where('price', '>=', $min))
            ->when($max !== null, fn (Builder $q) => $q->where('price', '<=', $max))
            ->when($request->boolean('flash'), fn (Builder $q) => $q->whereIn('id', FlashDeal::liveProductIds()))
            ->when($onSale, fn (Builder $q) => $q->where(function (Builder $w) {
                $w->whereColumn('compare_price', '>', 'price')->orWhereIn('id', FlashDeal::liveProductIds());
            }))
            ->when($newIn, fn (Builder $q) => $q->where('is_new', true))
            ->when($freeDelivery, fn (Builder $q) => $q->where('is_free_delivery', true))
            ->when($inStock, fn (Builder $q) => $q->where(function (Builder $w) {
                $w->where('track_inventory', false)->orWhere('stock', '>', 0)->orWhereHas('variants', fn (Builder $v) => $v->where('stock', '>', 0));
            }))
            ->when($sort === 'lo', fn (Builder $q) => $q->orderBy('price')->orderByDesc('id'))
            ->when($sort === 'hi', fn (Builder $q) => $q->orderByDesc('price')->orderByDesc('id'))
            ->when($sort === 'pop', fn (Builder $q) => $q->orderByDesc('sold_count')->orderByDesc('id'))
            ->when($sort === 'new', fn (Builder $q) => $q->orderByDesc('id'))
            ->paginate(12)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('frontend.layouts.product_items', ['products' => $products])->render(),
                'next' => $products->nextPageUrl(),
                'total' => $products->total(),
                'shown' => $products->count() + (($products->currentPage() - 1) * $products->perPage()),
            ]);
        }

        // Facets are built from everything in the current category, before the filters are applied.
        $variantQuery = fn () => ProductVariant::whereIn('product_id', $scope()->select('id'));

        return view('frontend.pages.shop', [
            'category' => $category,
            'trail' => $this->CategoryTrail($category),
            'products' => $products,
            'heading' => $category?->name ?? ($onSale ? 'Sale' : ($search !== '' ? 'Search: '.$search : 'All Products')),
            'term' => $search,
            'facetColors' => $variantQuery()->whereNotNull('color')->distinct()->orderBy('color')->pluck('color'),
            'facetSizes' => $variantQuery()->whereNotNull('size')->distinct()->orderBy('size')->pluck('size'),
            'priceCeiling' => (int) ceil((float) $scope()->max('price')),
            'filters' => compact('search', 'brands', 'colors', 'sizes', 'min', 'max', 'sort', 'onSale', 'newIn', 'inStock', 'freeDelivery'),
            'baseUrl' => $category ? $category->url : route('shop'),
        ]);
    } // End Method

    /**
     * @return list<Category>
     */
    private function CategoryTrail(?Category $category): array
    {
        $trail = [];

        for ($node = $category; $node; $node = $node->parent) {
            array_unshift($trail, $node);
        }

        return $trail;
    } // End Method

    /**
     * Active children of a category, taken from the visible menu tree.
     *
     * @return Collection<int, Category>
     */
    private function VisibleChildren(Category $category): Collection
    {
        $find = function (Collection $nodes) use (&$find, $category): ?Collection {
            foreach ($nodes as $node) {
                if ($node->id === $category->id) {
                    return $node->children;
                }

                $found = $find($node->children);

                if ($found !== null) {
                    return $found;
                }
            }

            return null;
        };

        return $find(Category::menuTree()) ?? new Collection;
    } // End Method
}
