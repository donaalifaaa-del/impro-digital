<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function index()
    {
        $admin = User::where('peran', 'admin')
            ->latest('id')
            ->get();

        return view('admin.admin.index', compact('admin'));
    }

    public function create()
    {
        return view('admin.admin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request
                ->file('foto')
                ->store('profile', 'public');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'peran' => 'admin',
            'foto' => $validated['foto'] ?? null,
        ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Admin berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        abort_unless($user->peran === 'admin', 404);

        return view('admin.admin.show', compact('user'));
    }

    public function edit(User $user)
    {
        abort_unless($user->peran === 'admin', 404);

        return view('admin.admin.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->peran === 'admin', 404);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'confirmed',
                Password::defaults(),
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            $validated['foto'] = $request
                ->file('foto')
                ->store('profile', 'public');
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        unset($validated['password']);

        $user->update($validated);

        return redirect()
            ->route('admin.admin.show', $user)
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->peran === 'admin', 404);

        // Admin tidak boleh menghapus dirinya sendiri.
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.admin.index')
                ->with('error', 'Akun admin yang sedang digunakan tidak dapat dihapus.');
        }

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Admin berhasil dihapus.');
    }
}