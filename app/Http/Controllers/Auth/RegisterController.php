<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Menampilkan form registrasi
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Menangani proses registrasi user baru
     */
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name'                      => 'required|string|max:255',
            'jenis_kelamin'             => 'required|in:Laki-laki,Perempuan',
            'email'                     => 'required|string|email|max:255|unique:users',
            'password'                  => 'required|string|min:8|confirmed',
            'nik'                       => 'required|string|size:16|unique:users', 
            'no_kk'                     => 'required|string|size:16', 
            'nomor_telepon'             => 'required|string|max:15', 
            'provinsi'                  => 'required', 
            'asal_desa_pemohon'         => 'required', 
            'kabupaten'                 => 'required', 
            'kecamatan'                 => 'required', 
        ], [
            // Pesan error dalam bahasa Indonesia
            'name.required'                     => 'Nama wajib diisi',
            'email.required'                    => 'Email wajib diisi',
            'email.email'                       => 'Format email tidak valid',
            'email.unique'                      => 'Email sudah terdaftar',
            'password.required'                 => 'Password wajib diisi',
            'password.min'                      => 'Password minimal 8 karakter',
            'password.confirmed'                => 'Konfirmasi password tidak cocok',
            'nik.required'                      => 'NIK wajib diisi',
            'nik.size'                          => 'NIK harus 16 digit',
            'nik.unique'                        => 'NIK sudah terdaftar',
            'no_kk.required'                    => 'Nomor KK wajib diisi',
            'no_kk.size'                        => 'Nomor KK harus 16 digit',
            'nomor_telepon.required'            => 'Nomor telepon wajib diisi',
            'provinsi.required'                 => 'Provinsi wajib diisi',
            'asal_desa_pemohon.required'        => 'Desa wajib diisi',
            'kabupaten.required'                => 'Kabupaten wajib diisi',
            'kecamatan.required'                => 'Kecamatan wajib diisi',
            'jenis_kelamin.required'            => 'Jenis Kelamin wajib diisi',
        ]);

        try {
            $user = User::create([
                'name'                  => $validatedData['name'],
                'email'                 => $validatedData['email'],
                'nik'                   => $validatedData['nik'],
                'no_kk'                 => $validatedData['no_kk'],
                'nomor_telepon'         => $validatedData['nomor_telepon'],
                'provinsi'              => $validatedData['provinsi'],
                'asal_desa_pemohon'     => $validatedData['asal_desa_pemohon'],
                'kabupaten'             => $validatedData['kabupaten'],
                'kecamatan'             => $validatedData['kecamatan'],
                'jenis_kelamin'         => $validatedData['jenis_kelamin'],
                'password'              => Hash::make($validatedData['password']),
                'profile_photo'         => null,    // PERBAIKAN: Eksplisit set ke null
                'role'                  => 'user',  // Default role adalah user biasa
            ]);

            // Login langsung setelah registrasi
            Auth::login($user);

            return redirect()->route('homepage')->with('success', 'Registrasi berhasil! Selamat datang!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.']);
        }
    }
}
