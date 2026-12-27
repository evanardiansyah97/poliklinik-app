<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user()->load('poli'),
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'digits:12'],
        ];

        $validated = $request->validate($rules);
        $user->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function editName()
    {
        return view('admin.profile.name');
    }

    public function updateName(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update(['nama' => $validated['nama']]);

        return redirect()->route('admin.profile.name.edit')->with('success', 'Nama admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diperbarui.');
    }

    public function updatePhoto(Request $request)
    {
        $validated = $request->validate([
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4', 'max:2048'],
            'foto_x' => ['nullable', 'integer', 'between:0,100'],
            'foto_y' => ['nullable', 'integer', 'between:0,100'],
        ], [
            'foto.required' => 'Silakan pilih file foto terlebih dahulu.',
            'foto.file' => 'File tidak valid.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, WEBP, GIF, atau MP4.',
            'foto.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $user = $request->user();

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $path = $validated['foto']->store('profile-photos', 'public');
        $x = $validated['foto_x'] ?? 50;
        $y = $validated['foto_y'] ?? 50;
        $user->update(['foto' => $path, 'foto_posisi' => "{$x}% {$y}%"]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil diperbarui.');
    }

}
