@extends('layouts.admin')

@section('title', 'Kelola ' . $leadership->role_title)
@section('header_title', 'Kelola ' . $leadership->role_title)

@section('content')
<div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); max-width: 900px; margin: 0 auto;">
    <div style="margin-bottom: 35px; border-bottom: 2px solid #f8f9fa; padding-bottom: 15px;">
        <h3 style="margin: 0; color: var(--primary); font-family: 'Playfair Display', serif; font-size: 1.8rem;">
            Profil {{ $leadership->role_title }}
        </h3>
        <p style="color: var(--text-light); margin-top: 5px;">Lengkapi data diri dan profil profesional untuk ditampilkan di halaman publik.</p>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 25px; border-left: 5px solid #28a745;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.leadership.update', $leadership->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px; margin-bottom: 30px;">
            <!-- Profile Picture Section -->
            <div>
                <label style="display: block; margin-bottom: 15px; font-weight: 600; color: var(--text-dark); font-size: 15px;">Foto Profil</label>
                <div style="margin-bottom: 20px; position: relative;">
                    @if($leadership->image_path)
                        <img src="{{ asset($leadership->image_path) }}" style="width: 100%; height: 350px; object-fit: cover; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    @else
                        <div style="width: 100%; height: 350px; background: #f0f4f8; border-radius: 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #cbd5e0; border: 2px dashed #e2e8f0;">
                            <i class="fas fa-user-circle" style="font-size: 5rem; margin-bottom: 15px;"></i>
                            <span style="font-size: 14px;">Belum Ada Foto</span>
                        </div>
                    @endif
                </div>
                <input type="file" name="image" style="width: 100%; font-size: 13px;">
                <small style="color: var(--text-light); display: block; margin-top: 8px;">Maksimal 10MB. Rasio terbaik 3:4 atau 1:1.</small>
            </div>

            <!-- Basic Info Section -->
            <div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $leadership->name) }}" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">Jabatan / Gelar</label>
                    <input type="text" name="role_title" value="{{ old('role_title', $leadership->role_title) }}" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">Instagram @username (Link URL)</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="padding: 12px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; color: #555;"><i class="fab fa-instagram"></i></span>
                        <input type="url" name="instagram_url" value="{{ old('instagram_url', $leadership->instagram_url) }}" placeholder="https://instagram.com/username" style="flex: 1; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">Quote / Kata Mutiara</label>
                    <textarea name="quote" rows="3" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-style: italic;" placeholder="Kata-kata bijak untuk ditampilkan di box pimpinan...">{{ old('quote', $leadership->quote) }}</textarea>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">Biografi Singkat</label>
            <textarea name="bio" rows="8" style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 8px; line-height: 1.6;" placeholder="Tuliskan biografi atau deskripsi tugas pimpinan di sini...">{{ old('bio', $leadership->bio) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-weight: 700; font-size: 16px; letter-spacing: 1px;">
            SIMPAN PERUBAHAN PROFIL
        </button>
    </form>
</div>
@endsection
