<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $categoryCount = ProductCategory::count();
        $activeCategoryCount = ProductCategory::active()->count();
        $productCount = Product::count();
        $availableProductCount = Product::available()->count();

        $today = now(config('cafe.timezone'))->toDateString();

        $todaysBookings = Booking::query()
            ->with(['user', 'cafeTable.floor'])
            ->whereDate('booking_date', $today)
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->orderBy('starts_at')
            ->get();

        $pendingBookingCount = $todaysBookings->where('status', Booking::STATUS_PENDING)->count();

        $recentProducts = Product::query()
            ->with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'categoryCount',
            'activeCategoryCount',
            'productCount',
            'availableProductCount',
            'todaysBookings',
            'pendingBookingCount',
            'recentProducts',
        ));
    }
}
