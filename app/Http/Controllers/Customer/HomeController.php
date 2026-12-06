<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = ProductCategory::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->available()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(4)
            ->get();

        $featuredProducts = Product::query()
            ->with('category')
            ->available()
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->latest()
            ->limit(6)
            ->get();

        return view('customer.home', compact('categories', 'featuredProducts'));
    }
}
