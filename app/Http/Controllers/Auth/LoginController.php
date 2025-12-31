<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        $sliders = \App\Models\AuthSlider::active()->orderBy('sort_order')->get();
        return view('auth.login', compact('sliders'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            switch ($user->role) {
                case 'admin':
                    return redirect()->intended('/admin/dashboard');
                case 'owner':
                    return redirect()->intended('/admin/dashboard');
                case 'employee':
                    return redirect()->intended('/employee/dashboard');
                case 'customer':
                    return redirect()->intended('/customer/dashboard');
                default:
                    return redirect()->intended('/');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        } catch (\Exception $e) {
            // If session is already expired, just clear auth
            Auth::logout();
        }
        
        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}
