<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    // Tampilkan form login admin
    public function showLoginForm()
    {

        return view('admin.login'); // file blade: resources/views/admin/login.blade.php
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->with('error', 'Akses hanya untuk admin.');
            }

            return redirect()->intended('/admin/dashboard');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/admin/login')->with('message', 'Berhasil logout.');
    }
}
