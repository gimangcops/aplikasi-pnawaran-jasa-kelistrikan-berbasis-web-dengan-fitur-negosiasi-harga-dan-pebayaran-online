<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuthController extends Controller
{
    public function loginform()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->intended('admin/dashboard');
            } else {
                return redirect('/');
            }
        } else {
            return back()->with('error', 'Username atau password salah');
        }
    }

    public function registerform()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'nohp'     => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:255',
        ]);

        try {
            DB::table('users')->insert([
                'name'       => $request->name,
                'username'   => $request->username,
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
                'nohp'       => $request->nohp,
                'alamat'     => $request->alamat,
                'role'       => 'customer',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::error('Registrasi gagal: ' . $e->getMessage());

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Registrasi gagal, silakan coba lagi.');
        }

        return redirect('login')->with('success', 'Registrasi berhasil, silakan login.');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
