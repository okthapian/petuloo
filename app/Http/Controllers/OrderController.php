<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::with('user', 'customer')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.orders.create', [
            'products' => Product::with('category')->where('is_active', true)
                ->where('is_available', true)->orderBy('sort_order')->orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'phone']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array', 'max:1000'],
            'quantities.*' => ['required', 'integer', 'min:0', 'max:100'],
            'cash_received' => ['required', 'integer', 'min:0'],
            'customer_id' => ['nullable', 'integer', Rule::exists('customers', 'id')],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'regex:/^\+?[0-9]{8,20}$/', 'unique:customers,phone'],
            'customer_address' => ['nullable', 'string', 'max:2000'],
            'customer_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if (! empty($data['customer_id']) && (filled($data['customer_name'] ?? null) || filled($data['customer_phone'] ?? null) || filled($data['customer_address'] ?? null) || $request->hasFile('customer_photo'))) {
            throw ValidationException::withMessages(['customer_id' => 'Pilih pelanggan lama atau isi pelanggan baru, bukan keduanya.']);
        }

        if (empty($data['customer_id']) && (filled($data['customer_phone'] ?? null) || filled($data['customer_address'] ?? null) || $request->hasFile('customer_photo')) && blank($data['customer_name'] ?? null)) {
            throw ValidationException::withMessages(['customer_name' => 'Isi nama pelanggan untuk menyimpan nomor HP, alamat, atau foto.']);
        }

        $quantities = collect($data['quantities'])->filter(fn ($quantity) => (int) $quantity > 0);

        if ($quantities->isEmpty()) {
            throw ValidationException::withMessages(['quantities' => 'Pilih setidaknya satu menu.']);
        }

        $photoPath = null;
        try {
            $order = DB::transaction(function () use ($quantities, $data, $request, &$photoPath) {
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

                if (! empty($data['customer_id'])) {
                    $customerId = $data['customer_id'];
                } else {
                    if ($request->hasFile('customer_photo')) {
                        $photoPath = $request->file('customer_photo')->store('customers', 'local');
                    }
                    $placeholder = blank($data['customer_name'] ?? null);
                    $customer = Customer::create([
                        'name' => $placeholder ? 'buyer' : $data['customer_name'],
                        'phone' => $data['customer_phone'] ?? null,
                        'address' => $data['customer_address'] ?? null,
                        'photo_path' => $photoPath,
                        'is_placeholder' => $placeholder,
                    ]);
                    if ($placeholder) {
                        $customer->update(['name' => 'buyer'.$customer->id]);
                    }
                    $customerId = $customer->id;
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'customer_id' => $customerId,
                    'total' => $total,
                    'cash_received' => $data['cash_received'],
                    'change_amount' => $data['cash_received'] - $total,
                ]);
                $order->items()->createMany($items);

                return $order;
            });
        } catch (\Throwable $exception) {
            if ($photoPath) {
                Storage::disk('local')->delete($photoPath);
            }
            throw $exception;
        }

        return redirect()->route('orders.show', $order)->with('status', 'Pembelian berhasil dicatat.');
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'user', 'customer')]);
    }
}
