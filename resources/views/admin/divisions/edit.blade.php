@extends('layouts.admin')

@section('title', 'Edit Divisi')
@section('header_title', 'Edit Divisi')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('division-images.update', $image->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Foto Saat Ini</label>
            @if($image->image_path)
                <img src="{{ asset($image->image_path) }}" style="width: 200px; height: 130px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; display: block;">
            @endif
            
            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Ganti Foto (Kosongkan jika tidak ingin mengubah)</label>
            <input type="file" name="image" class="btn" style="width: 100%; border: 1px dashed #ccc; padding: 20px; background: #fafafa; text-align: center;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Slug Divisi</label>
            <input type="text" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none; background: #f9f9f9;" value="{{ $image->division }}" disabled>
            <small style="color: var(--text-light);">Slug tidak dapat diubah.</small>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama/Judul Divisi <span style="color: #e74c3c;">*</span></label>
            <input type="text" name="title" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" value="{{ $image->title }}" required>
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Deskripsi/Tugas Divisi <span style="color: #e74c3c;">*</span></label>
            <textarea name="description" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none; height: 120px;" required>{{ $image->description }}</textarea>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <button type="submit" class="btn btn-primary" style="flex: 2; justify-content: center; padding: 15px; font-weight: 700;">PERBARUI DIVISI</button>
            <a href="{{ route('division-images.index') }}" class="btn" style="flex: 1; background: #eee; color: var(--text-dark); justify-content: center;">Batal</a>
        </div>
    </form>
</div>
@endsection
