<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leadership;
use Illuminate\Support\Facades\File;

class LeadershipController extends Controller
{
    public function edit(string $position_key)
    {
        $leadership = Leadership::where('position_key', $position_key)->first();
        
        // If doesn't exist, create a placeholder record
        if (!$leadership) {
            $leadership = Leadership::create([
                'position_key' => $position_key,
                'name' => 'Belum Diatur',
                'role_title' => $position_key === 'umum' ? 'Pimpinan Umum' : 'Pimpinan Redaksi',
            ]);
        }
        
        return view('admin.leadership.edit', compact('leadership'));
    }

    public function update(Request $request, string $id)
    {
        $leadership = Leadership::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'role_title' => 'required|string|max:255',
            'quote' => 'nullable|string',
            'bio' => 'nullable|string',
            'instagram_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $data = $request->only(['name', 'role_title', 'quote', 'bio', 'instagram_url']);

        if ($request->hasFile('image')) {
            if ($leadership->image_path && File::exists(public_path($leadership->image_path))) {
                File::delete(public_path($leadership->image_path));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/leadership'), $imageName);
            $data['image_path'] = 'uploads/leadership/' . $imageName;
        }

        $leadership->update($data);

        return redirect()->back()->with('success', 'Profil pimpinan berhasil diperbarui.');
    }
}
