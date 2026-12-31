<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $customers = Customer::withCount('orders')->withSum('orders', 'total')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')->orWhere('phone', 'like', '%'.$search.'%');
            }))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'search' => $search,
            'totalCustomers' => Customer::count(),
            'placeholderCount' => Customer::where('is_placeholder', true)->count(),
            'contactableCount' => Customer::where('is_placeholder', false)->whereNotNull('phone')->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.customers.form', ['customer' => new Customer]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $photo = $request->file('photo');
        unset($data['photo']);
        if ($photo) {
            $data['photo_path'] = $photo->store('customers', 'local');
        }

        $customer = Customer::create($data);

        return redirect()->route('customers.show', $customer)->with('status', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Customer $customer): View
    {
        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $customer->orders()->with('user')->latest()->paginate(15),
            'totalSpent' => $customer->orders()->sum('total'),
        ]);
    }

    public function edit(Customer $customer): View
    {
        return view('admin.customers.form', compact('customer'));
    }

    public function photo(Customer $customer): StreamedResponse
    {
        abort_unless($customer->photo_path && Storage::disk('local')->exists($customer->photo_path), 404);

        return Storage::disk('local')->response($customer->photo_path);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $this->validated($request, $customer);
        $photo = $request->file('photo');
        unset($data['photo']);
        if ($photo) {
            $previous = $customer->photo_path;
            $data['photo_path'] = $photo->store('customers', 'local');
        }

        $data['is_placeholder'] = false;
        $customer->update($data);
        if (isset($previous)) {
            Storage::disk('local')->delete($previous);
        }

        return redirect()->route('customers.show', $customer)->with('status', 'Data pelanggan berhasil diperbarui.');
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'phone' => ['nullable', 'regex:/^\+?[0-9]{8,20}$/', Rule::unique('customers', 'phone')->ignore($customer?->id)],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
