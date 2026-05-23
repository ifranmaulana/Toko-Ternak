<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect('/');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('USERNAME', $request->username)
                    ->where('PASSWORD', $request->password)
                    ->first();

        if ($user) {
            session([
                'user_id' => $user->ID_USER,
                'username' => $user->USERNAME,
                'user_role' => $user->ROLE,
                'user_name' => $user->NAMA_LENGKAP
            ]);
            return redirect('/')->with('success', 'Selamat datang kembali, ' . $user->NAMA_LENGKAP . '!');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
