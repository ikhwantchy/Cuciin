<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    // Constructor removed - middleware handled in routes

    public function showRegistrationForm()
    {
        $sliders = \App\Models\AuthSlider::active()->orderBy('sort_order')->get();
        return view('auth.register', compact('sliders'));
    }

    public function register(Request $request)
    {
        // Force role to customer - public registration is customer-only
        $request->merge(['role' => 'customer']);
        
        // Validate (no address required - will be added when placing order)
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create user (customer only)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        // Create customer record (address will be added later)
        Customer::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => null, // Will be filled when placing order
        ]);

        // Login the user
        Auth::login($user);
        $request->session()->regenerate();

        // Redirect to customer dashboard
        return redirect()->intended(route('customer.dashboard'))
            ->with('success', 'Selamat datang! Akun Anda berhasil dibuat.');
    }
}
