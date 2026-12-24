<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\WorkResult;

class PublicPageController extends Controller
{
    public function home()
    {
        return view('welcome', [
            'site' => SiteSetting::values(),
            'services' => Service::orderable()->get(),
            'results' => WorkResult::where('is_active', true)->latest()->take(6)->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(6)->get(),
        ]);
    }

    public function services()
    {
        return view('public.services', ['services' => Service::orderable()->get()]);
    }

    public function contact()
    {
        return view('public.contact', ['site' => SiteSetting::values()]);
    }
}
