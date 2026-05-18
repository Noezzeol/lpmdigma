@extends('layouts.admin')

@section('title', 'Edit Slide Hero')
@section('header_title', 'Edit Slide Hero')

@section('content')
@if($errors->any())
    <div class="alert alert-danger">
        <ul style="margin-bottom: 0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('slider-images.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Foto Saat Ini</label>
            <img src="{{ asset($slider->image_path) }}" style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
            
            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Ganti Foto (Kosongkan jika tidak ingin mengubah)</label>
            <input type="file" name="image" class="btn" style="width: 100%; border: 1px dashed #ccc; padding: 20px; background: #fafafa; text-align: center;">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Urutan Tampil</label>
            <input type="number" name="sort_order" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" value="{{ $slider->sort_order }}" required>
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-primary">Perbarui Slide</button>
            <a href="{{ route('slider-images.index') }}" class="btn" style="background: #eee; color: var(--text-dark);">Batal</a>
        </div>
    </form>
</div>
@endsection
