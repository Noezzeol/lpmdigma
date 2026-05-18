@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')
@section('header_title', 'Tambah Foto Galeri')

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
    <form action="{{ route('gallery-images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Pilih Foto</label>
            <input type="file" name="image" class="btn" style="width: 100%; border: 1px dashed #ccc; padding: 20px; background: #fafafa; text-align: center;" required>
            <small style="color: var(--text-light); display: block; margin-top: 5px;">Maksimal 10MB.</small>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Judul Foto (Opsional)</label>
            <input type="text" name="title" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" placeholder="Masukkan judul foto...">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Kategori</label>
            <input type="text" name="category" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" placeholder="E.g. Kegiatan, Dokumentasi, Rapat...">
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-primary">Simpan Foto</button>
            <a href="{{ route('gallery-images.index') }}" class="btn" style="background: #eee; color: var(--text-dark);">Batal</a>
        </div>
    </form>
</div>
@endsection
