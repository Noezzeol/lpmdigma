<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SliderImage;
use App\Models\WebsiteSetting;
use App\Models\TeamMember;
use App\Models\Leadership;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = SliderImage::orderBy('sort_order', 'asc')->get();
        $settings = WebsiteSetting::all()->pluck('value', 'key');
        
        return view('welcome', compact('sliders', 'settings'));
    }

    public function gallery()
    {
        $images = \App\Models\GalleryImage::latest()->get();
        return view('gallery', compact('images'));
    }

    public function team()
    {
        $members = TeamMember::orderBy('sort_order', 'asc')->get();
        return view('tim', compact('members'));
    }

    public function pimpinanUmum()
    {
        $leadership = Leadership::where('position_key', 'umum')->first();
        return view('pimpinan.umum', compact('leadership'));
    }

    public function pimpinanRedaksi()
    {
        $leadership = Leadership::where('position_key', 'redaksi')->first();
        return view('pimpinan.redaksi', compact('leadership'));
    }
}
