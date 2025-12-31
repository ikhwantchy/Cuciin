<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuthSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthSliderController extends Controller
{
    public function index()
    {
        $sliders = AuthSlider::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.auth_sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.auth_sliders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Allow SVG for icons
            'is_active' => 'required|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        $data = $request->only(['title', 'description', 'is_active', 'sort_order']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('auth_sliders', 'public');
            $data['image_path'] = $path;
        }

        AuthSlider::create($data);

        return redirect()->route('admin.auth-sliders.index')->with('success', 'Slider berhasil ditambahkan.');
    }

    public function edit(AuthSlider $authSlider)
    {
        return view('admin.auth_sliders.edit', compact('authSlider'));
    }

    public function update(Request $request, AuthSlider $authSlider)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'required|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        $data = $request->only(['title', 'description', 'is_active', 'sort_order']);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($authSlider->image_path && Storage::disk('public')->exists($authSlider->image_path)) {
                Storage::disk('public')->delete($authSlider->image_path);
            }

            $path = $request->file('image')->store('auth_sliders', 'public');
            $data['image_path'] = $path;
        }

        $authSlider->update($data);

        return redirect()->route('admin.auth-sliders.index')->with('success', 'Slider berhasil diperbarui.');
    }

    public function destroy(AuthSlider $authSlider)
    {
        if ($authSlider->image_path && Storage::disk('public')->exists($authSlider->image_path)) {
            Storage::disk('public')->delete($authSlider->image_path);
        }

        $authSlider->delete();

        return redirect()->route('admin.auth-sliders.index')->with('success', 'Slider berhasil dihapus.');
    }

    public function toggleStatus(AuthSlider $authSlider)
    {
        $authSlider->update(['is_active' => !$authSlider->is_active]);

        return back()->with('success', 'Status slider berhasil diperbarui.');
    }
}
