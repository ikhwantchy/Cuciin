<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = Auth::user();
        $customer = $user->customer;

        // Handle different tabs
        $tab = $request->get('tab', 'profile');
        
        if ($tab === 'edit') {
            return view('customer.profile.edit-info', compact('user', 'customer'));
        } elseif ($tab === 'security') {
            return view('customer.profile.security', compact('user', 'customer'));
        }

        // Default: show profile menu
        return view('customer.profile.edit', compact('user', 'customer'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $customer = $user->customer;

        // If only uploading photo
        if ($request->hasFile('profile_photo') && !$request->filled('name')) {
            $request->validate([
                'profile_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            \Log::info('Photo upload started for user: ' . $user->id);

            // Delete old photo if exists
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
                \Log::info('Old photo deleted: ' . $user->profile_photo);
            }

            // Store new photo
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            \Log::info('New photo stored at: ' . $path);
            
            $user->profile_photo = $path;
            $user->save();
            
            \Log::info('User profile_photo updated in database: ' . $user->profile_photo);

            return redirect()->route('customer.profile.edit', ['tab' => 'edit'])
                ->with('success', 'Foto profil berhasil diperbarui.');
        }

        // Full profile update
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            // Store new photo
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $path;
        }

        // Update User
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'profile_photo' => $user->profile_photo,
        ]);

        // Update Customer
        if ($customer) {
            $customer->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function deletePhoto()
    {
        $user = Auth::user();

        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $user->update(['profile_photo' => null]);

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }
}