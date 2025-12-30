<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Mengupdate data profil pengguna
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'nik' => ['required', 'string', 'size:16', Rule::unique('users')->ignore($user->id)],
            'no_kk' => ['required', 'string', 'size:16'],
            'nomor_telepon' => ['required', 'string', 'max:15'],
            'provinsi' => ['required', 'string'],
            'kabupaten' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'asal_desa_pemohon' => ['required', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah digunakan',
            'nik.required' => 'NIK wajib diisi',
            'nik.size' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'no_kk.required' => 'Nomor KK wajib diisi',
            'no_kk.size' => 'Nomor KK harus 16 digit',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi',
            'provinsi.required' => 'Provinsi wajib dipilih',
            'kabupaten.required' => 'Kabupaten wajib dipilih',
            'kecamatan.required' => 'Kecamatan wajib dipilih',
            'asal_desa_pemohon.required' => 'Asal desa wajib dipilih',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'profile_photo.image' => 'File harus berupa gambar',
            'profile_photo.mimes' => 'Format gambar harus: jpeg, png, jpg, atau gif',
            'profile_photo.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        try {
            // Update data dasar
            $user->name = $request->name;
            $user->email = $request->email;
            $user->nik = $request->nik;
            $user->no_kk = $request->no_kk;
            $user->nomor_telepon = $request->nomor_telepon;
            $user->provinsi = $request->provinsi;
            $user->kabupaten = $request->kabupaten;
            $user->kecamatan = $request->kecamatan;
            $user->asal_desa_pemohon = $request->asal_desa_pemohon;

            // Update password jika diisi
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            // Handle upload foto profil
            if ($request->hasFile('profile_photo')) {
                // Hapus foto lama jika ada
                if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                    Storage::disk('public')->delete($user->profile_photo);
                }

                // Simpan foto baru dengan nama yang unik
                $photoPath = $request->file('profile_photo')->store('profile_photos', 'public');
                $user->profile_photo = $photoPath;
            }

            $user->save();

            // Redirect berdasarkan role pengguna
            $redirectUrl = $this->getRedirectUrlBasedOnRole($user);

            return redirect($redirectUrl)->with('success', 'Profil berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui profil. Silakan coba lagi.']);
        }
    }

    /**
     * Menghapus foto profil
     */
    public function deletePhoto()
    {
        try {
            $user = Auth::user();

            // Hapus file foto dari storage
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            // Set profile_photo ke null di database
            $user->profile_photo = null;
            $user->save();

            // Redirect berdasarkan role pengguna
            $redirectUrl = $this->getRedirectUrlBasedOnRole($user);

            return redirect($redirectUrl)->with('success', 'Foto profil berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus foto profil.']);
        }
    }

    /**
     * Mendapatkan URL redirect berdasarkan role pengguna
     */
    private function getRedirectUrlBasedOnRole($user)
    {
        // Metode 1: Jika menggunakan kolom 'role' di tabel users
        if ($user->role === 'admin') {
            return route('halaman.index'); // Menuju halaman utama Admin
        } elseif ($user->role === 'user') {
            return route('homepage'); // Menuju halaman utama User
        }

        // Default fallback jika role tidak dikenali
        return route('profile.show');
    }
}