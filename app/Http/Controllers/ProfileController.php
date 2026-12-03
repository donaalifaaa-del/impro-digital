<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profile.
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui informasi profile.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'asal_sekolah' => [
                'nullable',
                'string',
                'max:255',
            ],

            'jurusan' => [
                'nullable',
                'string',
                'max:255',
            ],

            'nis_nim' => [
                'nullable',
                'string',
                'max:100',
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'alamat' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'tanggal_lahir' => [
                'nullable',
                'date',
            ],

            'mulai_magang' => [
                'nullable',
                'date',
            ],

            'selesai_magang' => [
                'nullable',
                'date',
                'after_or_equal:mulai_magang',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload foto profile
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            // Simpan foto baru
            $validated['foto'] = $request->file('foto')
                ->store('profile', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan data profile
        |--------------------------------------------------------------------------
        */

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'profile-updated');
    }

    /**
     * Menghapus akun.
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Hapus foto profile jika ada
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        auth()->logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}