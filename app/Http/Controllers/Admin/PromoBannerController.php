<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoBannerController extends Controller
{
    public function index()
    {
        $banners = PromoBanner::ordered()->paginate(10);
        return view('admin.promo-banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.promo-banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cta_text' => 'nullable|string|max:100',
            'cta_link' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        // Upload image
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('promo-banners', 'public');
            $validated['image_path'] = $imagePath;
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 1; // Default active

        PromoBanner::create($validated);

        return redirect()->route('admin.content.index', ['tab' => 'promo-banners'])
            ->with('success', 'Banner promo berhasil ditambahkan!');
    }

    public function edit(PromoBanner $promoBanner)
    {
        // Return JSON for AJAX requests (modal)
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($promoBanner);
        }
        
        // Return view for direct access
        return view('admin.promo-banners.edit', compact('promoBanner'));
    }

    public function update(Request $request, PromoBanner $promoBanner)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cta_text' => 'nullable|string|max:100',
            'cta_link' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        // Upload new image if provided
        if ($request->hasFile('image_path')) {
            // Delete old image
            if ($promoBanner->image_path) {
                Storage::disk('public')->delete($promoBanner->image_path);
            }
            
            $imagePath = $request->file('image_path')->store('promo-banners', 'public');
            $validated['image_path'] = $imagePath;
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : $promoBanner->is_active;

        $promoBanner->update($validated);

        return redirect()->route('admin.content.index', ['tab' => 'promo-banners'])
            ->with('success', 'Banner promo berhasil diperbarui!');
    }

    public function destroy(PromoBanner $promoBanner)
    {
        // Delete image
        if ($promoBanner->image_path) {
            Storage::disk('public')->delete($promoBanner->image_path);
        }

        $promoBanner->delete();

        return redirect()->route('admin.content.index', ['tab' => 'promo-banners'])
            ->with('success', 'Banner promo berhasil dihapus!');
    }

    public function toggleStatus(PromoBanner $promoBanner)
    {
        $promoBanner->update([
            'is_active' => !$promoBanner->is_active
        ]);

        return back()->with('success', 'Status banner berhasil diubah!');
    }
}
