<?php

namespace App\Support;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Builds the GA4-style ecommerce payloads that the storefront pushes to window.dataLayer.
 */
final class DataLayer
{
    public const CURRENCY = 'BDT';

    private const SESSION_KEY = 'data_layer_events';

    /**
     * One GA4 item for a product card, product page or quick view.
     *
     * @return array<string, mixed>
     */
    public static function productItem(Product $product, ?ProductVariant $variant = null, int $quantity = 1): array
    {
        $price = $variant ? $product->flashPrice((float) $variant->price) : $product->display_price;
        $old = $product->display_old_price;

        return self::clean([
            'item_id' => self::itemId($product->sku, $product->id),
            'item_name' => $product->name,
            'item_brand' => $product->relationLoaded('brand') ? $product->brand?->name : null,
            'item_category' => $product->relationLoaded('category') ? $product->category?->name : null,
            'item_variant' => $variant ? self::variantLabel($variant) : null,
            'price' => round($price, 2),
            'discount' => $old && $old > $price ? round($old - $price, 2) : null,
            'quantity' => $quantity,
        ]);
    }

    /**
     * One GA4 item for a line of the cart summary.
     *
     * @param  array<string, mixed>  $line
     * @return array<string, mixed>
     */
    public static function cartItem(array $line): array
    {
        $discount = ! empty($line['old_price']) ? round((float) $line['old_price'] - (float) $line['unit_price'], 2) : null;

        return self::clean([
            'item_id' => self::itemId($line['sku'] ?? null, (int) $line['product_id']),
            'item_name' => $line['name'],
            'item_brand' => $line['brand'] ?? null,
            'item_category' => $line['category'] ?? null,
            'item_variant' => $line['variant'] ?? null,
            'price' => round((float) $line['unit_price'], 2),
            'discount' => $discount,
            'quantity' => (int) $line['quantity'],
        ]);
    }

    /**
     * The ecommerce object for the cart summary (view_cart, begin_checkout).
     *
     * @param  array<string, mixed>  $summary
     * @return array<string, mixed>
     */
    public static function cart(array $summary): array
    {
        return self::clean([
            'currency' => self::CURRENCY,
            'value' => round((float) $summary['subtotal'], 2),
            'coupon' => $summary['coupon']['code'] ?? null,
            'items' => array_map(fn (array $line) => self::cartItem($line), array_values($summary['items'])),
        ]);
    }

    /**
     * The ecommerce object of a placed order (purchase), with hashed customer data for ad-platform matching.
     *
     * @return array<string, mixed>
     */
    public static function purchase(Order $order): array
    {
        $order->loadMissing('items.product.category', 'items.product.brand');

        return self::clean([
            'transaction_id' => $order->number,
            'currency' => self::CURRENCY,
            'value' => round((float) $order->total, 2),
            'tax' => 0,
            'shipping' => round((float) $order->delivery_fee, 2),
            'discount' => round((float) $order->discount, 2),
            'coupon' => $order->coupon_code,
            'payment_type' => $order->payment_label,
            'shipping_tier' => $order->zone_label,
            'items' => $order->items->map(fn (OrderItem $item) => self::clean([
                'item_id' => self::itemId($item->sku, (int) $item->product_id),
                'item_name' => $item->name,
                'item_brand' => $item->product?->brand?->name,
                'item_category' => $item->product?->category?->name,
                'item_variant' => $item->variant_label,
                'price' => round((float) $item->unit_price, 2),
                'quantity' => (int) $item->quantity,
            ]))->values()->all(),
            'user_data' => self::clean([
                'em' => self::hash($order->email),
                'ph' => self::hash(self::phone($order->phone)),
            ]),
        ]);
    }

    /**
     * Queues an event for the next storefront page the visitor receives.
     *
     * @param  array<string, mixed>  $params
     */
    public static function flash(string $event, array $params = []): void
    {
        session()->push(self::SESSION_KEY, ['event' => $event, 'params' => $params]);
    }

    public static function isQueued(string $event): bool
    {
        return collect((array) session()->get(self::SESSION_KEY, []))->contains('event', $event);
    }

    /**
     * Everything the page script needs for the current storefront page.
     *
     * @param  array<string, mixed>  $data  The variables of the view being rendered.
     * @return array<string, mixed>
     */
    public static function page(array $data): array
    {
        $route = (string) request()->route()?->getName();
        $payload = [
            'page_type' => self::pageType($route),
            'user_id' => auth()->id(),
            'list_name' => null,
            'events' => (array) session()->pull(self::SESSION_KEY, []),
        ];

        $product = $data['product'] ?? null;
        $products = $data['products'] ?? null;

        if ($route === 'product.show' && $product instanceof Product) {
            $product->loadMissing('brand', 'category', 'variants');
            $variant = $product->variants->first(fn (ProductVariant $v) => $v->stock > 0 || ! $product->track_inventory) ?? $product->variants->first();
            $item = self::productItem($product, $variant);

            $payload['view_item'] = [
                'currency' => self::CURRENCY,
                'value' => $item['price'],
                'items' => [$item],
            ];
        }

        if ($route === 'category.show') {
            $payload['list_name'] = 'Category: '.($data['category']->name ?? 'Products');
        } elseif ($route === 'shop') {
            $payload['list_name'] = 'Shop';
        } elseif ($route === 'search') {
            $payload['list_name'] = 'Search results';
            $payload['search'] = [
                'search_term' => (string) ($data['term'] ?? ''),
                'results_count' => $products instanceof LengthAwarePaginator ? $products->total() : (is_countable($products) ? count($products) : 0),
            ];
        } elseif ($route === 'flash-deals') {
            $payload['list_name'] = 'Flash deals';
        } elseif ($route === 'account.wishlist') {
            $payload['list_name'] = 'Wishlist';
        }

        if ($route === 'checkout.success' && ($data['order'] ?? null) instanceof Order) {
            $payload['purchase'] = self::purchase($data['order']);
        }

        return $payload;
    }

    private static function pageType(string $route): string
    {
        return match (true) {
            $route === 'home' => 'home',
            in_array($route, ['shop', 'category.show'], true) => 'category',
            $route === 'search' => 'search',
            $route === 'product.show' => 'product',
            $route === 'cart.index' => 'cart',
            $route === 'checkout.show' => 'checkout',
            $route === 'checkout.success' => 'purchase',
            $route === 'flash-deals' => 'flash_deals',
            str_starts_with($route, 'account.') => 'account',
            default => 'content',
        };
    }

    private static function itemId(?string $sku, int $productId): string
    {
        return filled($sku) ? (string) $sku : (string) $productId;
    }

    private static function variantLabel(ProductVariant $variant): string
    {
        return collect([
            $variant->size ? 'Size: '.$variant->size : null,
            $variant->color ? 'Color: '.$variant->color : null,
        ])->filter()->implode(' / ');
    }

    /** Bangladeshi mobile numbers in international form without the plus sign, as ad platforms expect. */
    private static function phone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        return str_starts_with($digits, '01') ? '88'.$digits : $digits;
    }

    private static function hash(?string $value): ?string
    {
        $value = mb_strtolower(trim((string) $value));

        return $value === '' ? null : hash('sha256', $value);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private static function clean(array $values): array
    {
        return array_filter($values, fn (mixed $value) => $value !== null && $value !== '' && $value !== []);
    }
}
