<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'categories' => Category::whereHas('products', fn ($query) => $query->where('is_active', true))
                ->with(['products' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
                ->withMin(['products as starting_price' => fn ($query) => $query->where('is_active', true)], 'price')
                ->orderBy('sort_order')->take(3)->get(),
            'featured' => Product::with('category')->where('is_active', true)->where('is_featured', true)
                ->orderBy('sort_order')->take(3)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        return view('menu.index', [
            'categories' => Category::whereHas('products', fn ($query) => $query->where('is_active', true))
                ->orderBy('sort_order')->get(),
            'products' => Product::with('category')->where('is_active', true)
                ->when($request->filled('category'), fn ($query) => $query->whereHas('category',
                    fn ($category) => $category->where('slug', $request->input('category'))))
                ->orderBy('sort_order')->paginate(12)->withQueryString(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('menu.show', ['product' => $product->load('category')]);
    }
}
