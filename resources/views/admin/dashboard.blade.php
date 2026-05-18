@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Admin')

@section('content')
<div class="welcome-msg" style="margin-bottom: 30px;">
    <h1 style="color: var(--text-dark); font-size: 24px;">Selamat Datang di Dashboard Admin LPM DIGMA!</h1>
</div>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px;">
    <div class="card stat-card" style="display: flex; align-items: center; gap: 20px; transition: 0.3s;">
        <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; background: #e3f2fd; color: #1e88e5;"><i class="fas fa-user-friends"></i></div>
        <div class="stat-info">
            <h3 style="font-size: 28px; color: var(--text-dark);">1</h3>
            <p style="color: var(--text-light); font-size: 14px;">Total User</p>
        </div>
    </div>
    <div class="card stat-card" style="display: flex; align-items: center; gap: 20px; transition: 0.3s;">
        <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; background: #fff8e1; color: #ffb300;"><i class="fas fa-file-signature"></i></div>
        <div class="stat-info">
            <h3 style="font-size: 28px; color: var(--text-dark);">0</h3>
            <p style="color: var(--text-light); font-size: 14px;">Pendaftaran</p>
        </div>
    </div>
    <div class="card stat-card" style="display: flex; align-items: center; gap: 20px; transition: 0.3s;">
        <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; background: #e8f5e9; color: #43a047;"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-info">
            <h3 style="font-size: 28px; color: var(--text-dark);">0</h3>
            <p style="color: var(--text-light); font-size: 14px;">Oprec Aktif</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="section-header" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 18px; color: var(--text-dark);">Antrean Pendaftaran Baru</h2>
        <a href="#" style="font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 600;">Lihat Semua</a>
    </div>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="padding: 15px 0; border-bottom: 1px solid #f9f9f9; font-size: 14px; text-align: left; color: var(--text-light);">Nama Lengkap</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #f9f9f9; font-size: 14px; text-align: left; color: var(--text-light);">NIM</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #f9f9f9; font-size: 14px; text-align: left; color: var(--text-light);">Divisi Pilihan</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #f9f9f9; font-size: 14px; text-align: left; color: var(--text-light);">Tanggal</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #f9f9f9; font-size: 14px; text-align: left; color: var(--text-light);">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5" style="text-align: center; color: var(--text-light); padding: 50px 0;">
                    <i class="fas fa-info-circle" style="font-size: 24px; display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                    Belum ada data pendaftaran masuk saat ini.
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
