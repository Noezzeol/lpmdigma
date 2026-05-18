@extends('layouts.admin')

@section('title', 'Kelola Divisi')
@section('header_title', 'Informasi Divisi')

@section('content')
<div class="header-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h1 style="color: var(--text-dark);">Kelola Informasi Divisi</h1>
        <p style="color: var(--text-light);">Kelola foto dokumentasi dan informasi setiap divisi.</p>
    </div>
    <a href="{{ route('division-images.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Divisi</a>
</div>

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">No. Urut</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Foto</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Divisi</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Judul</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Deskripsi</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($images as $img)
            <tr>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9; font-weight: bold; color: var(--primary);">{{ $loop->iteration }}</td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;">
                    @if($img->image_path)
                        <img src="{{ asset($img->image_path) }}" class="thumb">
                    @else
                        <div class="thumb" style="display: flex; align-items: center; justify-content: center;"><i class="fas fa-image" style="color: #ccc;"></i></div>
                    @endif
                </td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;"><code style="background: #f0f0f0; padding: 2px 5px; border-radius: 4px;">{{ $img->division }}</code></td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9; font-weight: 600;">{{ $img->title }}</td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9; max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--text-light);">{{ $img->description }}</td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;">
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('division-images.edit', $img->id) }}" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('division-images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus divisi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
