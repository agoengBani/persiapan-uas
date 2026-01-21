<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function form_login()
    {
        return view('login'); // panggil file login.blade.php
    }

    public function proses_login(Request $request)
    {
        $login = $request->only('email', 'password');

        // cek
        if (Auth::guard('admin')->attempt($login)) {
            return redirect('/dosen');
        }

        return back()->with('gagal', 'Gagal Login!');
    }
}
