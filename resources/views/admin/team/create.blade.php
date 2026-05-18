@extends('layouts.admin')

@section('title', 'Tambah Tim')
@section('header_title', 'Tambah Tim')

@section('content')
<div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; color: var(--primary); font-family: 'Playfair Display', serif;">Tambah Tim Baru</h3>
        <a href="{{ route('admin.team.index') }}" style="color: var(--text-light); text-decoration: none; font-size: 14px;">
            <i class="fas fa-chevron-left"></i> <b>Kembali</b>
        </a>
    </div>

    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Pilih Foto <span style="color: #e74c3c;">*</span></label>
            <input type="file" name="image" class="btn" style="width: 100%; border: 1px dashed #ccc; padding: 20px; background: #fafafa; text-align: center;" required>
            <small style="color: var(--text-light); display: block; margin-top: 5px;">Maksimal 10MB. Format: JPG, PNG.</small>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">Nama Tim <span style="color: #e74c3c;">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan Nama Tim" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;" required>
        </div>


        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">Deskripsi <span style="color: #e74c3c;">*</span></label>
            <textarea name="description" rows="5" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; resize: vertical;" placeholder="Masukkan Deskripsi Tim" required>{{ old('description') }}</textarea>
        </div>


        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-weight: 700; font-size: 16px; letter-spacing: 1px; border-radius: 10px; justify-content: center;">
            SIMPAN
        </button>
    </form>
</div>
@endsection
