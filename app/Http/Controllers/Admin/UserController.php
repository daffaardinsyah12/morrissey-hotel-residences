<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->orderBy('role')->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.pengguna.index', compact('users'));
    }

    public function create()
    {
        return view('admin.pengguna.form', ['user' => new User(['role' => 'resepsionis'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['role'] = $request->validate(['role' => ['required', 'in:admin,resepsionis,tamu']])['role'];
        User::create($data);

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pengguna.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);
        $role = $request->validate(['role' => ['required', 'in:admin,resepsionis,tamu']])['role'];

        if ($user->id === $request->user()->id && $role !== 'admin') {
            return back()->with('error', 'Anda tidak bisa menurunkan peran akun Anda sendiri.');
        }
        $data['role'] = $role;
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }
        if ($user->reservations()->exists()) {
            return back()->with('error', 'Pengguna ini punya riwayat reservasi, jadi tidak bisa dihapus.');
        }
        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
        ]);
    }
}
