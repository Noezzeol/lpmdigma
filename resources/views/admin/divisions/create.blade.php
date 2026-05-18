@extends('layouts.admin')

@section('title', 'Tambah Divisi')
@section('header_title', 'Tambah Divisi')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('division-images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Pilih Foto Divisi <span style="color: #e74c3c;">*</span></label>
            <input type="file" name="image" class="btn" style="width: 100%; border: 1px dashed #ccc; padding: 20px; background: #fafafa; text-align: center;" required>
            <small style="color: var(--text-light); display: block; margin-top: 5px;">Maksimal 10MB. Format: JPG, PNG.</small>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Slug Divisi (Unik) <span style="color: #e74c3c;">*</span></label>
            <input type="text" name="division" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" placeholder="E.g. fotografer-videografi" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama/Judul Divisi <span style="color: #e74c3c;">*</span></label>
            <input type="text" name="title" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" placeholder="E.g. Divisi Fotografi & Videografi" required>
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Deskripsi/Tugas Divisi <span style="color: #e74c3c;">*</span></label>
            <textarea name="description" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none; height: 120px;" placeholder="Jelaskan peran dan tugas divisi ini..." required></textarea>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <button type="submit" class="btn btn-primary" style="flex: 2; justify-content: center; padding: 15px; font-weight: 700;">SIMPAN DIVISI</button>
            <a href="{{ route('division-images.index') }}" class="btn" style="flex: 1; background: #eee; color: var(--text-dark); justify-content: center;">Batal</a>
        </div>
    </form>
</div>
@endsection
