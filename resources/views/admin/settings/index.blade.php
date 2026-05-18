@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('header_title', 'Pengaturan Website')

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
<div class="card">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <h3 style="margin-bottom: 20px; border-bottom: 2px solid var(--bg); padding-bottom: 10px; color: var(--primary);">Sambutan Pimpinan</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">
            <div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Judul Sambutan</label>
                    <input type="text" name="sambutan_heading" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" value="{{ $settings['sambutan_heading'] ?? 'Prakata Pimpinan Umum' }}">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Isi Sambutan</label>
                    <textarea name="sambutan_content" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none; height: 150px;">{{ $settings['sambutan_content'] ?? '' }}</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Nama Penandatangan</label>
                        <input type="text" name="sambutan_signature_name" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" value="{{ $settings['sambutan_signature_name'] ?? '' }}">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Jabatan Penandatangan</label>
                        <input type="text" name="sambutan_signature_title" class="card" style="width: 100%; padding: 12px; border: 1px solid #eee; box-shadow: none;" value="{{ $settings['sambutan_signature_title'] ?? '' }}">
                    </div>
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark);">Foto Pimpinan</label>
                @if(isset($settings['sambutan_image']))
                    <img src="{{ asset($settings['sambutan_image']) }}" style="width: 200px; height: 260px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; display: block;">
                @endif
                <input type="file" name="sambutan_image" class="btn" style="width: 100%; border: 1px dashed #ccc; padding: 20px; background: #fafafa; text-align: center;">
            </div>
        </div>

        <h3 style="margin-bottom: 20px; border-bottom: 2px solid var(--bg); padding-bottom: 10px; color: var(--primary);">Video Utama (YouTube)</h3>
        
        <div style="margin-bottom: 40px; max-width: 600px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">YouTube Video ID</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <span style="color: var(--text-light); white-space: nowrap;">https://www.youtube.com/watch?v=</span>
                <input type="text" name="video_youtube_id" class="card" style="flex-grow: 1; padding: 12px; border: 1px solid #eee; box-shadow: none;" value="{{ $settings['video_youtube_id'] ?? 'N-YBduJt9l0' }}">
            </div>
            <small style="color: var(--text-light); margin-top: 5px; display: block;">Masukkan ID video (contoh: N-YBduJt9l0)</small>
        </div>

        <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 16px;"><i class="fas fa-save"></i> Simpan Semua Pengaturan</button>
    </form>
</div>
@endsection
