@extends('layouts.admin')

@section('title', 'Kelola Galeri Foto')
@section('header_title', 'Galeri Foto')

@section('content')
<div class="header-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h1 style="color: var(--text-dark);">Kelola Galeri Foto</h1>
        <p style="color: var(--text-light);">Kelola foto-foto kegiatan dan dokumentasi LPM DIGMA.</p>
    </div>
    <a href="{{ route('gallery-images.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Foto</a>
</div>

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Foto</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Judul</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Kategori</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Tanggal</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($images as $img)
            <tr>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;">
                    <img src="{{ asset($img->image_path) }}" class="thumb">
                </td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9; font-weight: 600;">{{ $img->title ?? '-' }}</td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;"><span style="background: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase;">{{ $img->category ?? 'Umum' }}</span></td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9; color: var(--text-light);">{{ $img->created_at->format('d/m/Y') }}</td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;">
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('gallery-images.edit', $img->id) }}" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('gallery-images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-light);">Belum ada foto galeri.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
