<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'activeCount' => Product::where('is_active', true)->count(),
            'draftCount' => Product::where('is_active', false)->count(),
            'categoryCount' => Category::count(),
            'recentProducts' => Product::with('category')->latest()->take(5)->get(),
        ]);
    }
}
