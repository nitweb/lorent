<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\FlashDeal;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const RELATIONS = ['images', 'variants', 'category', 'brand'];

    public function Index(): View
    {
        $homeCategories = Category::homeList();

        if ($homeCategories->isEmpty()) {
            $homeCategories = Category::menuTree();
        }

        $categorySections = $homeCategories
            ->map(function (Category $category) {
                $products = Product::active()->inCategory($category->id)->with(self::RELATIONS)->latest('id')->limit(10)->get();

                return [
                    'category' => $category,
                    'products' => $products,
                ];
            })
            ->filter(fn (array $section) => $section['products']->isNotEmpty())
            ->values();

        $flashDeal = FlashDeal::live()->firstWhere('show_on_home', true);

        return view('frontend.index', [
            'banners' => Banner::active()->get()->unique('slot')->keyBy('slot'),
            'homeCategories' => $homeCategories,
            'flashDeal' => $flashDeal,
            'flashProducts' => $flashDeal?->activeProducts(10) ?? collect(),
            'featuredProducts' => Product::active()->where('is_featured', true)->with(self::RELATIONS)->latest('id')->limit(10)->get(),
            'newProducts' => Product::active()->where('is_new', true)->with(self::RELATIONS)->latest('id')->limit(10)->get(),
            'categorySections' => $categorySections,
        ]);
    } // End Method
}
