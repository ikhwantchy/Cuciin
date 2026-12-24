<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\AuthSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    /**
     * Display the unified content management page
     */
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'promo-banners');

        // Get banners
        $banners = Banner::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'banners_page');

        // Get auth sliders
        $sliders = AuthSlider::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'sliders_page');

        // Get promo banners (for customer dashboard)
        $promoBanners = \App\Models\PromoBanner::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'promo_banners_page');

        return view('admin.content.index', compact('banners', 'sliders', 'promoBanners', 'activeTab'));
    }

    /**
     * Store a new banner
     */
    public function storeBanner(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'title.required' => 'Judul banner wajib diisi.',
            'image.required' => 'Gambar banner wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ]);

        $data = $request->only(['title', 'link_url', 'start_date', 'end_date', 'is_active', 'sort_order']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('banners', 'public');
            $data['image_path'] = $path;
        }

        Banner::create($data);

        return redirect()->route('admin.content.index', ['tab' => 'banners'])
            ->with('success', 'Banner berhasil ditambahkan.');
    }

    /**
     * Update an existing banner
     */
    public function updateBanner(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'title.required' => 'Judul banner wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ]);

        $data = $request->only(['title', 'link_url', 'start_date', 'end_date', 'is_active', 'sort_order']);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                Storage::disk('public')->delete($banner->image_path);
            }

            $path = $request->file('image')->store('banners', 'public');
            $data['image_path'] = $path;
        }

        $banner->update($data);

        return redirect()->route('admin.content.index', ['tab' => 'banners'])
            ->with('success', 'Banner berhasil diperbarui.');
    }

    /**
     * Delete a banner
     */
    public function destroyBanner(Banner $banner)
    {
        if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
            Storage::disk('public')->delete($banner->image_path);
        }

        $banner->delete();

        return redirect()->route('admin.content.index', ['tab' => 'banners'])
            ->with('success', 'Banner berhasil dihapus.');
    }

    /**
     * Toggle banner status
     */
    public function toggleBannerStatus(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);

        return back()->with('success', 'Status banner berhasil diperbarui.');
    }

    /**
     * Store a new auth slider
     */
    public function storeSlider(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'required|boolean',
            'sort_order' => 'required|integer|min:0',
        ], [
            'title.required' => 'Judul slider wajib diisi.',
            'description.required' => 'Deskripsi slider wajib diisi.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
            'sort_order.required' => 'Urutan tampilan wajib diisi.',
        ]);

        $data = $request->only(['title', 'description', 'is_active', 'sort_order']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('auth_sliders', 'public');
            $data['image_path'] = $path;
        }

        AuthSlider::create($data);

        return redirect()->route('admin.content.index', ['tab' => 'sliders'])
            ->with('success', 'Slider berhasil ditambahkan.');
    }

    /**
     * Update an existing auth slider
     */
    public function updateSlider(Request $request, AuthSlider $slider)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'required|boolean',
            'sort_order' => 'required|integer|min:0',
        ], [
            'title.required' => 'Judul slider wajib diisi.',
            'description.required' => 'Deskripsi slider wajib diisi.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
            'sort_order.required' => 'Urutan tampilan wajib diisi.',
        ]);

        $data = $request->only(['title', 'description', 'is_active', 'sort_order']);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image_path && Storage::disk('public')->exists($slider->image_path)) {
                Storage::disk('public')->delete($slider->image_path);
            }

            $path = $request->file('image')->store('auth_sliders', 'public');
            $data['image_path'] = $path;
        }

        $slider->update($data);

        return redirect()->route('admin.content.index', ['tab' => 'sliders'])
            ->with('success', 'Slider berhasil diperbarui.');
    }

    /**
     * Delete an auth slider
     */
    public function destroySlider(AuthSlider $slider)
    {
        if ($slider->image_path && Storage::disk('public')->exists($slider->image_path)) {
            Storage::disk('public')->delete($slider->image_path);
        }

        $slider->delete();

        return redirect()->route('admin.content.index', ['tab' => 'sliders'])
            ->with('success', 'Slider berhasil dihapus.');
    }

    /**
     * Toggle slider status
     */
    public function toggleSliderStatus(AuthSlider $slider)
    {
        $slider->update(['is_active' => !$slider->is_active]);

        return back()->with('success', 'Status slider berhasil diperbarui.');
    }

    /**
     * Get banner data for editing (API)
     */
    public function editBannerApi(Banner $banner)
    {
        return response()->json([
            'id' => $banner->id,
            'title' => $banner->title,
            'link_url' => $banner->link_url,
            'start_date' => $banner->start_date ? $banner->start_date->format('Y-m-d') : null,
            'end_date' => $banner->end_date ? $banner->end_date->format('Y-m-d') : null,
            'is_active' => $banner->is_active,
            'sort_order' => $banner->sort_order,
            'image_path' => $banner->image_path,
        ]);
    }

    /**
     * Get slider data for editing (API)
     */
    public function editSliderApi(AuthSlider $slider)
    {
        return response()->json([
            'id' => $slider->id,
            'title' => $slider->title,
            'description' => $slider->description,
            'is_active' => $slider->is_active,
            'sort_order' => $slider->sort_order,
            'image_path' => $slider->image_path,
        ]);
    }
}

