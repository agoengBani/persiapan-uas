<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginDosenController extends Controller
{
    public function form_login_dosen()
    {
        return view('login-dosen'); // panggil file login.blade.php
    }

    public function proses_login_dosen(Request $request)
    {
        $login = $request->only('email', 'password');

        // cek
        if (Auth::guard('dosen')->attempt($login)) {
            return redirect('/tes-dosen');
        }

        return back()->with('gagal', 'Gagal Login!');
    }
}
