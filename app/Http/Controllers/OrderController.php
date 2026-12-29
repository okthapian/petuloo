<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::with('user')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.orders.create', [
            'products' => Product::with('category')->where('is_active', true)
                ->where('is_available', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array', 'max:1000'],
            'quantities.*' => ['required', 'integer', 'min:0', 'max:100'],
            'cash_received' => ['required', 'integer', 'min:0'],
        ]);

        $quantities = collect($data['quantities'])->filter(fn ($quantity) => (int) $quantity > 0);

        if ($quantities->isEmpty()) {
            throw ValidationException::withMessages(['quantities' => 'Pilih setidaknya satu menu.']);
        }

        $order = DB::transaction(function () use ($quantities, $data, $request) {
            $products = Product::whereKey($quantities->keys()->all())->lockForUpdate()->get()->keyBy('id');
            $items = [];
            $total = 0;

            foreach ($quantities as $id => $quantity) {
                $product = $products->get($id);

                if (! $product || ! $product->is_active || ! $product->is_available) {
                    throw ValidationException::withMessages(['quantities' => 'Menu yang dipilih sudah tidak tersedia. Muat ulang halaman dan pilih kembali.']);
                }

                $subtotal = $product->price * (int) $quantity;
                $total += $subtotal;
                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => (int) $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            if ($data['cash_received'] < $total) {
                throw ValidationException::withMessages(['cash_received' => 'Uang diterima kurang dari total belanja.']);
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total' => $total,
                'cash_received' => $data['cash_received'],
                'change_amount' => $data['cash_received'] - $total,
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('status', 'Pembelian berhasil dicatat.');
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'user')]);
    }
}
