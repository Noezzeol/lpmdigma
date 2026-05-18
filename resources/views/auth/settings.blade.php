<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Akun - LPM DIGMA</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #5a6a72;
            --primary-dark: #2c3e50;
            --secondary-color: #2980b9;
            --accent-color: #f39c12;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: #f4f7f6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header & Navigation */
        .header {
            background: #5a6a72;
            padding: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            width: 100%;
        }
        
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 40px;
            position: relative;
            height: 70px;
        }
        
        .nav-left, .nav-right-menu {
            display: flex;
            list-style: none;
            gap: 15px;
            margin: 0;
            padding: 0;
        }
        
        .nav-left {
            position: absolute;
            left: 40px;
        }
        
        .nav-right-menu {
            position: absolute;
            right: 40px;
            align-items: center;
            gap: 10px;
        }
        
        .nav-left a, .nav-right-menu a {
            color: #fff;
            text-decoration: none;
            padding: 25px 18px;
            font-size: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: block;
            position: relative;
        }
        
        .nav-left a:hover, .nav-right-menu a:hover {
            color: #aed6f1;
        }
        
        .nav-left a.active::after {
            content: '';
            position: absolute;
            bottom: 20px;
            left: 18px;
            right: 18px;
            height: 3px;
            background: #3498db;
            border-radius: 2px;
        }

        /* Dropdown Styles */
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: #5a6a72;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            list-style: none;
            padding: 10px 0;
            border-radius: 0 0 8px 8px;
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            top: 100%;
        }

        .dropdown-menu li a {
            padding: 20px 20px !important;
            text-transform: none !important;
            font-weight: 500 !important;
            letter-spacing: normal !important;
            border-bottom: 4px solid rgba(255,255,255,0.1);
        }

        .dropdown-menu li:last-child a {
            border-bottom: none;
        }

        .dropdown-menu li a::after {
            display: none !important;
        }

        .dropdown-menu li a:hover {
            background: rgba(255,255,255,0.1);
            padding-left: 25px !important;
        }

        .nav-btn-auth {
            background: #fff !important;
            color: #1a5276 !important;
            padding: 8px 25px !important;
            border-radius: 30px !important;
            margin-left: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: inline-block !important;
            line-height: normal !important;
        }

        .nav-btn-auth:hover {
            background: #f8f9fa !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            color: #1a5276 !important;
        }
        
        .logo-wrapper {
            width: 90px;
            height: 90px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            top: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            z-index: 10;
        }
        
        .nav-logo {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            object-fit: contain;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 100px 20px 60px;
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
        }

        .profile-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            display: grid;
            grid-template-columns: 300px 1fr;
        }

        .profile-sidebar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 40px 30px;
            color: #fff;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid rgba(255,255,255,0.3);
            margin-bottom: 20px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-sidebar h2 {
            font-size: 1.4rem;
            margin-bottom: 5px;
        }

        .profile-sidebar p {
            opacity: 0.8;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .profile-nav {
            width: 100%;
            list-style: none;
            text-align: left;
        }

        .profile-nav li {
            margin-bottom: 10px;
        }

        .profile-nav a {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
        }

        .profile-nav a:hover, .profile-nav a.active {
            background: #fff;
            color: var(--primary-color);
        }

        .profile-body {
            padding: 40px;
        }

        .profile-header {
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .profile-header h1 {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-family: 'Playfair Display', serif;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(26, 82, 118, 0.1);
        }

        .btn-update {
            background: var(--accent-color);
            color: #fff;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
            font-size: 1rem;
        }

        .btn-update:hover {
            background: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(230, 126, 34, 0.3);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #2c4a5e, #1a5276);
            padding: 60px 20px 30px;
            position: relative;
            color: #fff;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .footer-logo img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }

        .footer-logo h3 {
            font-size: 1.2rem;
        }

        .footer-contact {
            list-style: none;
            margin-bottom: 25px;
        }

        .footer-contact li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 14px;
            opacity: 0.9;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--accent-color);
            transform: translateY(-3px);
        }

        .footer-bottom {
            max-width: 1100px;
            margin: 40px auto 0;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .nav-left, .nav-right-menu {
                display: none;
            }
            .profile-card {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .footer-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <ul class="nav-left">
                <li><a href="/">HOME</a></li>
                <li class="dropdown">
                    <a href="#">PROFIL <i class="fas fa-chevron-down" style="font-size: 10px; margin-left: 5px;"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('pimpinan.umum') }}">PIMPINAN UMUM</a></li>
                        <li><a href="{{ route('pimpinan.redaksi') }}">PIMPINAN REDAKSI</a></li>
                        <li><a href="{{ route('divisi') }}">DIVISI</a></li>
                        <li><a href="{{ route('tim') }}">TIM</a></li>
                    </ul>
                </li>
                <li><a href="#">VISI MISI</a></li>
                <li><a href="/presensi">PRESENSI</a></li>
            </ul>
            
            <a href="/" class="logo-wrapper">
                <img src="/images/logo.png" alt="Logo LPM" class="nav-logo">
            </a>
            
            <ul class="nav-right-menu">
                <li><a href="#">GALERI</a></li>
                <li><a href="#">KONTAK</a></li>
                @auth
                    <li><a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('settings') }}" class="nav-btn-auth">DASHBOARD</a></li>
                @else
                    <li><a href="/login" class="nav-btn-auth">LOGIN</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-card">
            <div class="profile-sidebar">
                <div class="profile-image">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=fff&color=1a5276&size=128" alt="{{ $user->name }}">
                </div>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->email }}</p>

                <ul class="profile-nav">
                    <li><a href="#" class="active"><i class="fas fa-user-cog"></i> Pengaturan Akun</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <a href="#" onclick="this.closest('form').submit()"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="profile-body">
                <div class="profile-header">
                    <h1>Pengaturan Akun</h1>
                </div>

                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nim">NIM</label>
                            <input type="text" name="nim" id="nim" class="form-control" value="{{ old('nim', $user->nim) }}">
                        </div>
                        <div class="form-group">
                            <label for="divisi">Divisi</label>
                            <input type="text" name="divisi" id="divisi" class="form-control" value="{{ old('divisi', $user->divisi) }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="jabatan">Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan" class="form-control" value="{{ old('jabatan', $user->jabatan) }}">
                    </div>

                    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">
                    
                    <div class="profile-header" style="margin-bottom: 20px;">
                        <h1 style="font-size: 1.4rem;">Ganti Password</h1>
                        <p style="color: #666; font-size: 0.85rem; margin-top: 5px;">Kosongkan jika tidak ingin mengubah password.</p>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <input type="password" name="password" id="password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn-update">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-info">
                <div class="footer-logo">
                    <img src="/images/logo.png" alt="Logo">
                    <div>
                        <h3>LPM DIGMA</h3>
                    </div>
                </div>
                
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Jl. A. Yani Km. 06, Desa Panggung, Kecamatan Pelaihari, Kabupaten Tanah Laut, Kalimantan Selatan, Kode Pos 70815</span>
                    </li>
                </ul>
                
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>2026 | Created with Rehad Edya Mecca</p>
        </div>
    </footer>
</body>
</html>
