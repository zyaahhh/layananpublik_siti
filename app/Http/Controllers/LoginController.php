<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        } else {
            return view('login');
        }
    }

    public function actionLogin(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Debug: cek inputan
        \Log::info('Login attempt', ['username' => $request->username]);

        $admin = Admin::where('username', $request->username)->first();

        if (!$admin) {
            return redirect('/login')->with('error', 'Username atau password tidak ditemukan');
        }

        // Debug: cek hash password cocok?
        if (!Hash::check($request->password, $admin->password)) {
            return redirect('/login')->with('error', 'Password salah');
        }

        // Login pakai Auth::login()
        Auth::login($admin);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', 'Login berhasil!');
    }

    public function actionLogout()
    {
        Auth::logout();
        return redirect('/login')->with('success', 'Berhasil logout');
    }
}
