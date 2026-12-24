<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\WorkResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageController extends Controller
{
    private const IMAGE = 'image|mimes:jpeg,png,jpg,webp|max:4096';

    public function edit()
    {
        return view('admin.homepage.edit', [
            'site' => SiteSetting::values(),
            'results' => WorkResult::latest()->get(),
            'testimonials' => Testimonial::latest()->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_title' => 'required|string|max:120',
            'hero_subtitle' => 'required|string|max:300',
            'hero_photo' => 'nullable|' . self::IMAGE,
            'about_text' => 'required|string|max:1500',
            'vision' => 'nullable|string|max:500',
            'mission' => 'nullable|string|max:500',
            'pickup_area' => 'nullable|string|max:150',
            'hours' => 'required|string|max:150',
            'address' => 'required|string|max:300',
            'whatsapp' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 \-]{7,}$/'],
            'email' => 'required|email|max:150',
            'stat_items' => 'nullable|string|max:30',
            'stat_rating' => 'nullable|string|max:30',
        ]);
        unset($data['hero_photo']);

        if ($request->hasFile('hero_photo')) {
            $this->deleteFile(SiteSetting::get('hero_image'));
            $data['hero_image'] = $request->file('hero_photo')->store('homepage', 'public');
        }

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Isi beranda disimpan.');
    }

    public function storeResult(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'before' => 'required|' . self::IMAGE,
            'after' => 'required|' . self::IMAGE,
        ]);

        WorkResult::create([
            'title' => $request->title,
            'before_path' => $request->file('before')->store('homepage', 'public'),
            'after_path' => $request->file('after')->store('homepage', 'public'),
        ]);

        return back()->with('success', 'Foto sebelum/sesudah ditambahkan.');
    }

    public function toggleResult(WorkResult $result)
    {
        $result->update(['is_active' => !$result->is_active]);

        return back()->with('success', $result->is_active ? 'Foto ditampilkan.' : 'Foto disembunyikan.');
    }

    public function destroyResult(WorkResult $result)
    {
        $this->deleteFile($result->before_path);
        $this->deleteFile($result->after_path);
        $result->delete();

        return back()->with('success', 'Foto dihapus.');
    }

    public function storeTestimonial(Request $request)
    {
        Testimonial::create($request->validate([
            'name' => 'required|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'message' => 'required|string|max:500',
        ]));

        return back()->with('success', 'Testimoni ditambahkan.');
    }

    public function toggleTestimonial(Testimonial $testimonial)
    {
        $testimonial->update(['is_active' => !$testimonial->is_active]);

        return back()->with('success', $testimonial->is_active ? 'Testimoni ditampilkan.' : 'Testimoni disembunyikan.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimoni dihapus.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
