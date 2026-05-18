<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SliderImage;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = SliderImage::orderBy('sort_order', 'asc')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sort_order' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        $data = $request->only(['sort_order']);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/sliders'), $imageName);
            $data['image_path'] = 'uploads/sliders/' . $imageName;
        }

        SliderImage::create($data);

        return redirect()->route('slider-images.index')->with('success', 'Slide hero berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $slider = SliderImage::findOrFail($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $slider = SliderImage::findOrFail($id);

        $request->validate([
            'sort_order' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        $data = $request->only(['sort_order']);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image_path && File::exists(public_path($slider->image_path))) {
                File::delete(public_path($slider->image_path));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/sliders'), $imageName);
            $data['image_path'] = 'uploads/sliders/' . $imageName;
        }

        $slider->update($data);

        return redirect()->route('slider-images.index')->with('success', 'Slide hero berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slider = SliderImage::findOrFail($id);
        
        if ($slider->image_path && File::exists(public_path($slider->image_path))) {
            File::delete(public_path($slider->image_path));
        }

        $slider->delete();

        return redirect()->route('slider-images.index')->with('success', 'Slide hero berhasil dihapus.');
    }
}
