@extends('layouts.admin')

@section('title', 'Kelola Tim')
@section('header_title', 'Kelola Tim')

@section('content')
<div style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h3 style="margin: 0; color: var(--primary); font-family: 'Playfair Display', serif;">Daftar Tim LPM Digma</h3>
        <a href="{{ route('admin.team.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Anggota
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 15px; text-align: center; border-bottom: 2px solid #eee; width: 50px;">No</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee; width: 80px;">Foto</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Nama Tim</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #eee;">Deskripsi</th>
                    <th style="padding: 15px; text-align: center; border-bottom: 2px solid #eee; width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td style="padding: 15px; text-align: center; border-bottom: 1px solid #eee;">
                            {{ $loop->iteration }}
                        </td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee;">
                            @if($member->image_path)
                                <img src="{{ asset($member->image_path) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div style="width: 50px; height: 50px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #ccc;">
                                    <i class="fas fa-users" style="font-size: 1.2rem;"></i>
                                </div>
                            @endif
                        </td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee; font-weight: 600; color: var(--text-dark);">
                            {{ $member->name }}
                        </td>
                        <td style="padding: 15px; border-bottom: 1px solid #eee; font-size: 13px; color: #666; max-width: 300px;">
                            {{ Str::limit($member->description, 100) }}
                        </td>
                        <td style="padding: 15px; text-align: center; border-bottom: 1px solid #eee;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('admin.team.edit', $member->id) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 11px;" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.team.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="background: #e74c3c; color: white; padding: 5px 10px; font-size: 11px; border: none; border-radius: 5px; cursor: pointer;" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 30px; text-align: center; color: var(--text-light);">
                            Belum ada data tim.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
