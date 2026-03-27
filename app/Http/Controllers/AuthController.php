<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('auth/login');
    }

    public function loginProses(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required|min:8',
        ],[
            'email.required' => 'Email Tidak Boleh Kosong',
            'password.required' => 'Password Tidak Boleh Kosong',
            'password.min' => 'Password Minimal 8 karakter',
        ]);
        $data = array(
            'email' => $request->email,
            'password' => $request->password,
        );

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
        $request->session()->regenerate(); // penting biar CSRF token baru
        return redirect()->route('dashboard')->with('success', 'Login berhasil');
        } else {
            return redirect()->back()->with('error', 'Email atau Password Salah');
        }
    }

    public function logout(){
        Auth::logout();

        return redirect()->route('login')->with('success', 'Anda Berhasi Logout');
    }
}

