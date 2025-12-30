<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan form login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Menangani proses login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'     => 'required|email',
            'password'  => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect berdasarkan role user
            if (Auth::user()->role == 'admin') {
                return redirect()->route('halaman.index');
            } else {
                return redirect()->route('homepage');
            }
        }

        return back()->withErrors([
            'email'     => 'Email anda salah.',
            'password'  => 'Password anda salah.',
        ])->withInput($request->only('email', 'password'));
    }

    /**
     * Menangani proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // return redirect()->route('login')->with('success', 'Anda berhasil logout dari sistem!');
        return redirect()->away('https://desamerahputih.org/login')->with('success', 'Anda berhasil logout dari sistem!');
    }
}
