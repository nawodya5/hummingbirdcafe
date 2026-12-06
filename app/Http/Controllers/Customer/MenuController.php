<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $categorySlug = (string) $request->query('category');

        $categories = ProductCategory::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with('category')
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($query) => $query->where('slug', $categorySlug));
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('customer.menu._products', compact('products'));
        }

        return view('customer.menu.index', compact(
            'products',
            'categories',
            'search',
            'categorySlug',
        ));
    }

    public function show(Product $product): View
    {
        $product->load('category');

        abort_unless($product->category->is_active, 404);

        return view('customer.menu.show', compact('product'));
    }
}
