<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DivisionImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class DivisionImageController extends Controller
{
    /**
     * Public page display
     */
    public function publicIndex()
    {
        $divisions = DivisionImage::orderBy('id', 'asc')->get();
        return view('divisi', compact('divisions'));
    }

    /**
     * Display a listing of the resource in Admin Dashboard.
     */
    public function index()
    {
        $images = DivisionImage::orderBy('id', 'asc')->get();
        return view('admin.divisions.index', compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.divisions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'division' => 'required|string|unique:division_images,division',
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        $data = $request->only(['division', 'title', 'description']);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/divisions'), $imageName);
            $data['image_path'] = 'uploads/divisions/' . $imageName;
        }

        DivisionImage::create($data);

        return redirect()->route('division-images.index')->with('success', 'Halaman divisi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $image = DivisionImage::findOrFail($id);
        return view('admin.divisions.edit', compact('image'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $image = DivisionImage::findOrFail($id);

        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($image->image_path && File::exists(public_path($image->image_path))) {
                File::delete(public_path($image->image_path));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/divisions'), $imageName);
            $data['image_path'] = 'uploads/divisions/' . $imageName;
        }

        $image->update($data);

        return redirect()->route('division-images.index')->with('success', 'Data divisi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $image = DivisionImage::findOrFail($id);
        
        if ($image->image_path && File::exists(public_path($image->image_path))) {
            File::delete(public_path($image->image_path));
        }

        $image->delete();

        return redirect()->route('division-images.index')->with('success', 'Data divisi berhasil dihapus.');
    }
}
