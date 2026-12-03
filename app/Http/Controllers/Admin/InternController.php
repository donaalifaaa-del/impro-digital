<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class InternController extends Controller
{
    public function index()
    {
        $intern = User::where('peran', 'intern')
            ->latest('id')
            ->get();

        return view('admin.intern.index', compact('intern'));
    }

    public function create()
    {
        return view('admin.intern.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'asal_sekolah' => ['nullable', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'nis_nim' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'tanggal_lahir' => ['nullable', 'date'],
            'mulai_magang' => ['nullable', 'date'],
            'selesai_magang' => ['nullable', 'date', 'after_or_equal:mulai_magang'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('profile', 'public');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'peran' => 'intern',
            'foto' => $validated['foto'] ?? null,
            'asal_sekolah' => $validated['asal_sekolah'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
            'nis_nim' => $validated['nis_nim'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'mulai_magang' => $validated['mulai_magang'] ?? null,
            'selesai_magang' => $validated['selesai_magang'] ?? null,
        ]);

        return redirect()
            ->route('admin.intern.index')
            ->with('success', 'Data intern berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        abort_unless($user->peran === 'intern', 404);

        return view('admin.intern.show', compact('user'));
    }

    public function edit(User $user)
    {
        abort_unless($user->peran === 'intern', 404);

        return view('admin.intern.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->peran === 'intern', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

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

            'asal_sekolah' => ['nullable', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'nis_nim' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'tanggal_lahir' => ['nullable', 'date'],
            'mulai_magang' => ['nullable', 'date'],
            'selesai_magang' => [
                'nullable',
                'date',
                'after_or_equal:mulai_magang',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Foto
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {

            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            $validated['foto'] = $request
                ->file('foto')
                ->store('profile', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | Password
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['password'])) {

            $user->password = Hash::make($validated['password']);

        }

        unset($validated['password']);

        /*
        |--------------------------------------------------------------------------
        | Update Data
        |--------------------------------------------------------------------------
        */

        $user->update($validated);

        return redirect()
            ->route('admin.intern.show', $user)
            ->with('success', 'Data intern berhasil diperbarui.');
    }

    public function destroy(User $user)
{
    abort_unless($user->peran === 'intern', 404);

    if ($user->foto) {
        Storage::disk('public')->delete($user->foto);
    }

    $user->delete();

    return redirect()
        ->route('admin.intern.index')
        ->with('success', 'Data intern berhasil dihapus.');
}

}