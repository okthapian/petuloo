<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('admin.staff.index', ['staffMembers' => User::where('is_admin', true)->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.staff.form', ['staff' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['owner', 'karyawan'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([...$data, 'is_admin' => true]);

        return redirect()->route('staff.index')->with('status', 'Akun staf berhasil dibuat.');
    }

    public function edit(User $staff): View
    {
        abort_unless($staff->is_admin, 404);

        return view('admin.staff.form', compact('staff'));
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        abort_unless($staff->is_admin, 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'role' => ['required', Rule::in(['owner', 'karyawan'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($request->user()->is($staff) && $data['role'] !== 'owner') {
            return back()->withErrors(['role' => 'Owner tidak dapat menurunkan peran akun sendiri.'])->withInput();
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $staff->update($data);

        return redirect()->route('staff.index')->with('status', 'Akun staf berhasil diperbarui.');
    }
}
