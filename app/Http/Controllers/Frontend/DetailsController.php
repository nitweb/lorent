<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Frontend\Concerns\ListsProducts;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DetailsController extends Controller
{
    use ListsProducts;

    private const RELATIONS = ['images', 'variants', 'category', 'brand'];

    public function ProductDetails(Product $product): View
    {
        abort_unless($product->status === 'active', 404);

        $product->load(['images', 'variants', 'category.parent', 'brand']);

        $related = Product::active()
            ->with(self::RELATIONS)
            ->whereKeyNot($product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->latest('id')
            ->limit(10)
            ->get();

        return view('frontend.details.product_details', [
            'product' => $product,
            'trail' => $this->CategoryTrail($product->category),
            'related' => $related,
        ]);
    } // End Method

    /**
     * A category with sub-categories opens as a landing page; a leaf (or "Shop all") opens the product listing.
     */
    public function CategoryDetails(Request $request, Category $category): View|JsonResponse
    {
        abort_unless($category->is_active, 404);

        $children = $this->VisibleChildren($category);

        if ($children->isEmpty() || $request->expectsJson() || $request->query() !== []) {
            return $this->ProductListing($request, $category);
        }

        $inCategory = fn () => Product::active()->inCategory($category->id)->with(self::RELATIONS);

        return view('frontend.details.category_details', [
            'category' => $category,
            'trail' => $this->CategoryTrail($category),
            'children' => $children,
            'newProducts' => $inCategory()->latest('id')->limit(12)->get(),
            'trendingProducts' => $inCategory()->orderByDesc('sold_count')->orderByDesc('id')->limit(12)->get(),
        ]);
    } // End Method
}
