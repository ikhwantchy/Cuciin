<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function services()
    {
        $services = Service::where('status', 'active')->orderBy('name')->get();
        return view('public.services', compact('services'));
    }

    public function contact()
    {
        return view('public.contact');
    }
}