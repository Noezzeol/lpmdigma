@extends('layouts.admin')

@section('title', 'Kelola Slider Hero')
@section('header_title', 'Slider Hero')

@section('content')
<div class="header-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h1 style="color: var(--text-dark);">Kelola Foto Slide</h1>
        <p style="color: var(--text-light);">Kelola foto-foto yang muncul di bagian atas halaman utama.</p>
    </div>
    <a href="{{ route('slider-images.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Slide</a>
</div>

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Urutan</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Foto</th>
                <th style="text-align: left; color: var(--text-light); font-weight: 500; font-size: 13px; padding-bottom: 15px; border-bottom: 1px solid #eee;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sliders as $slider)
            <tr>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9; font-weight: bold; color: var(--primary);">{{ $slider->sort_order }}</td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;">
                    <img src="{{ asset($slider->image_path) }}" class="thumb" style="width: 120px; height: 70px;">
                </td>
                <td style="padding: 20px 0; border-bottom: 1px solid #f9f9f9;">
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('slider-images.edit', $slider->id) }}" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('slider-images.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Hapus slide ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center; padding: 40px; color: var(--text-light);">Belum ada slide hero.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
