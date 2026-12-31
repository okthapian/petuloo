<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->input('category')))
            ->when($request->input('status') === 'active', fn ($query) => $query->where('is_active', true))
            ->when($request->input('status') === 'draft', fn ($query) => $query->where('is_active', false))
            ->orderBy('sort_order')->latest()->paginate(12)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $base = Str::slug($data['name']) ?: 'menu';
        $slug = $base;
        $suffix = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        $data['slug'] = $slug;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        Product::create($data);

        return redirect()->route('products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request);
        $oldImage = $product->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }

        $product->update($data);

        if (isset($data['image_path']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image_path;
        $product->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('products.index')->with('status', 'Produk berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:0'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', File::image()->max('4mb')],
        ]);

        unset($data['image']);

        return [
            ...$data,
            'is_active' => $request->boolean('is_active'),
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function storeImage(Request $request): string
    {
        $image = $request->file('image');

        $stream = @fopen($image->getPathname(), 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                'image' => 'File gambar sementara tidak dapat dibaca. Periksa folder temporary PHP lalu unggah ulang.',
            ]);
        }

        $path = 'products/'.$image->hashName();

        try {
            $stored = Storage::disk('public')->put($path, $stream);
        } finally {
            fclose($stream);
        }

        if (! $stored) {
            throw ValidationException::withMessages([
                'image' => 'Gambar gagal disimpan. Periksa izin folder storage lalu unggah ulang.',
            ]);
        }

        return $path;
    }
}
