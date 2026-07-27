<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('pages.Profile.profile', ['user' => $request->user()]);
    }

    /**
     * Update Informasi Pribadi.
     * Form kirim field: name, email, phone, location, avatar
     * -> disimpan ke kolom asli: nama_lengkap, email, nomor_telepon, lokasi, foto_profil
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|email|unique:pengguna,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'location' => 'nullable|string|max:100',
            'avatar'   => 'nullable|image|max:2048',
        ]);

        $data = [
            'nama_lengkap'  => $validated['name'],
            'email'         => $validated['email'],
            'nomor_telepon' => $validated['phone'] ?? null,
            'lokasi'        => $validated['location'] ?? null,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $data['foto_profil'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Perubahan berhasil disimpan.');
    }

    /**
     * Ubah Password.
     * Form kirim: current_password, password, password_confirmation
     * -> dicek & disimpan ke kolom asli: kata_sandi
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (! Hash::check($data['current_password'], $user->kata_sandi)) {
            return back()
                ->with('error', 'Kata sandi saat ini tidak sesuai.')
                ->with('show_password_modal', true);
        }

        $user->update([
            'kata_sandi' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }
}