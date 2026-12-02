<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Demo login: admin / admin123
        if ($request->username === 'admin' && $request->password === 'admin123') {
            $request->session()->put('user', [
                'name'     => 'Administrator KurusKu',
                'username' => 'admin',
            ]);

            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah.'])
            ->withInput(['username' => $request->username]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('user');
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}