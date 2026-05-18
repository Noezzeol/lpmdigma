<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [
            'sambutan_heading' => 'nullable|string',
            'sambutan_content' => 'nullable|string',
            'sambutan_signature_name' => 'nullable|string',
            'sambutan_signature_title' => 'nullable|string',
            'video_youtube_id' => 'nullable|string',
            'sambutan_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ];

        $request->validate($rules);

        $keys = [
            'sambutan_heading',
            'sambutan_content',
            'sambutan_signature_name',
            'sambutan_signature_title',
            'video_youtube_id'
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                WebsiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->get($key)]
                );
            }
        }

        if ($request->hasFile('sambutan_image')) {
            $oldSetting = WebsiteSetting::where('key', 'sambutan_image')->first();
            if ($oldSetting && $oldSetting->value && File::exists(public_path($oldSetting->value))) {
                File::delete(public_path($oldSetting->value));
            }

            $imageName = 'sambutan_' . time() . '.' . $request->sambutan_image->extension();
            $request->sambutan_image->move(public_path('uploads/settings'), $imageName);
            
            WebsiteSetting::updateOrCreate(
                ['key' => 'sambutan_image'],
                ['value' => 'uploads/settings/' . $imageName, 'type' => 'image']
            );
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}
