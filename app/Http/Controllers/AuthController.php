<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function loginAuth(Request $request)
    {
        $action = $request->input('action');

        if ($action === 'login') {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:6',
            ]);

            if (Auth::attempt($request->only('email', 'password'))) {
                if (Auth::user()->role === 'HEAD_STAFF') {
                    return redirect()->intended('/headstaff/data');
                } elseif (Auth::user()->role === 'STAFF') {
                    return redirect()->intended('/responses/responses');
                } else {
                    return redirect()->intended('/report/report');
                }
            }

            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        } elseif ($action === 'register') {
            $request->validate([
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'GUEST',
            ]);

            Auth::login($user);
            if (Auth::user()->role === 'HEAD_STAFF') {
                return redirect()->intended('/staff');
            } elseif (Auth::user()->role === 'STAFF') {
                return redirect()->intended('/responses/responses');
            } else {
                return redirect()->intended('/reports/article');
            }
        }

        return back()->withErrors(['action' => 'Aksi tidak valid.']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login')->with('logout');
    }

    /**
     * Display the specified resource.
     */
    public function registerForm(Request $request)
    {
        return view('auth.register');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Buat user baru
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // default role is 'GUEST'
            'role' => 'GUEST',
        ]);

        // Login otomatis setelah registrasi
        Auth::login($user);

        // Redirect ke halaman dashboard
        return redirect()->intended('/');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
