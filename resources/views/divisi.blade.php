<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Divisi - LPM DIGMA</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #5a6a72;
            --secondary-color: #3a4a52;
            --accent-color: #f39c12;
            --dark-color: #2c3338;
            --light-color: #f8f9fa;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; line-height: 1.6; color: var(--text-dark); background: #fdfdfd; }
        
        .header { background: #5a6a72; box-shadow: 0 2px 10px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 1000; }
        .nav-container { max-width: 1400px; margin: 0 auto; display: flex; justify-content: center; align-items: center; padding: 0 40px; position: relative; height: 70px; }
        .nav-left, .nav-right-menu { display: flex; list-style: none; gap: 15px; margin: 0; padding: 0; }
        .nav-left { position: absolute; left: 40px; }
        .nav-right-menu { position: absolute; right: 40px; align-items: center; }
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
        .nav-left a:hover, .nav-right-menu a:hover { color: #aed6f1; }
        .nav-left a.active { position: relative; }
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
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute; top: 100%; left: 0; background: #5a6a72; min-width: 200px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2); z-index: 1000; opacity: 0; visibility: hidden;
            transition: all 0.3s ease; list-style: none; padding: 10px 0; border-radius: 0 0 8px 8px;
        }
        .dropdown:hover .dropdown-menu { opacity: 1; visibility: visible; top: 100%; }
        .dropdown-menu li a {
            padding: 20px 20px !important; text-transform: none !important; font-weight: 500 !important;
            letter-spacing: normal !important; border-bottom: 4px solid rgba(255,255,255,0.1); color: #fff !important;
        }
        .dropdown-menu li:last-child a { border-bottom: none; }
        .dropdown-menu li a::after { display: none !important; }
        .dropdown-menu li a:hover { background: rgba(255,255,255,0.1); padding-left: 25px !important; color: #aed6f1 !important; }

        .logo-wrapper { width: 80px; height: 80px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; position: relative; top: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); z-index: 10; }
        .nav-logo { width: 65px; height: 65px; object-fit: contain; }
        .nav-btn-auth { background: #fff !important; color: #1a5276 !important; padding: 8px 25px !important; border-radius: 30px !important; margin-left: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); font-weight: 700 !important; }

        /* Hero Page */
        .page-hero { height: 350px; background: linear-gradient(rgba(90, 106, 114, 0.85), rgba(90, 106, 114, 0.85)), url('/images/slider/slide2.jpg') center/cover; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #fff; text-align: center; }
        .page-hero h1 { font-family: 'Playfair Display', serif; font-size: 3.5rem; }

        .content-section { padding: 80px 20px; max-width: 1100px; margin: 0 auto; }
        
        /* Vertical Extended Layout */
        .division-entry { 
            display: flex; 
            align-items: center; 
            gap: 60px; 
            margin-bottom: 100px; 
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            transition: transform 0.3s ease;
        }
        .division-entry:hover { transform: translateY(-5px); }
        .division-entry:nth-child(even) { flex-direction: row-reverse; }
        
        .division-image { 
            flex: 1; 
            height: 400px; 
            border-radius: 15px; 
            overflow: hidden; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .division-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .division-entry:hover .division-image img { transform: scale(1.05); }
        
        .division-placeholder {
            width: 100%; height: 100%; background: #f0f4f8; display: flex; align-items: center; justify-content: center; flex-direction: column; color: var(--text-light);
        }
        .division-placeholder i { font-size: 4rem; color: #d1d9e2; margin-bottom: 15px; }

        .division-content { flex: 1; }
        .division-content h2 { 
            font-family: 'Playfair Display', serif; 
            color: var(--primary-color); 
            font-size: 2.5rem; 
            margin-bottom: 20px; 
            position: relative; 
            padding-bottom: 15px; 
        }
        .division-content h2::after { content: ''; position: absolute; bottom: 0; left: 0; width: 60px; height: 5px; background: var(--accent-color); border-radius: 5px; }
        .division-entry:nth-child(even) .division-content h2::after { left: auto; right: 0; }
        .division-entry:nth-child(even) .division-content { text-align: right; }
        
        .division-content p { font-size: 1.1rem; color: var(--text-light); text-align: justify; line-height: 1.8; }
        .division-entry:nth-child(even) .division-content p { text-align: right; }

        .footer { background: linear-gradient(135deg, #3a4a52, #5a6a72); padding: 60px 20px 30px; color: #fff; margin-top: 60px; }
        .footer-container { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 50px; }
        .footer-logo { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .footer-logo img { width: 60px; height: 60px; border-radius: 50%; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 40px; padding-top: 25px; text-align: center; font-size: 14px; opacity: 0.7; }

        @media (max-width: 992px) {
            .division-entry, .division-entry:nth-child(even) { flex-direction: column; gap: 30px; text-align: center !important; }
            .division-content h2::after { left: 50% !important; transform: translateX(-50%); }
            .division-content p { text-align: center !important; }
            .division-image { width: 100%; flex: none; height: 300px; }
        }
        @media (max-width: 768px) {
            .nav-left, .nav-right-menu { display: none; }
            .page-hero h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <ul class="nav-left">
                <li><a href="/">HOME</a></li>
                <li class="dropdown">
                    <a href="#" class="active">PROFIL <i class="fas fa-chevron-down" style="font-size: 10px; margin-left: 5px;"></i></a>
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
                <img src="/images/logo.png" alt="Logo" class="nav-logo">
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

    <section class="page-hero">
        <h1>Divisi LPM DIGMA</h1>
    </section>

    <main class="content-section">
        @foreach($divisions as $div)
        <div class="division-entry">
            <div class="division-image">
                @if($div->image_path)
                    <img src="{{ asset($div->image_path) }}" alt="{{ $div->title }}">
                @else
                    <div class="division-placeholder">
                        <i class="fas fa-image"></i>
                        <p>Dokumentasi {{ $div->title }}</p>
                    </div>
                @endif
            </div>
            <div class="division-content">
                <h2>{{ $div->title }}</h2>
                <p>{{ $div->description }}</p>
            </div>
        </div>
        @endforeach
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div>
                <div class="footer-logo">
                    <img src="/images/logo.png" alt="Logo">
                    <h3>LPM DIGMA</h3>
                </div>
                <p style="opacity: 0.8; font-size: 14px;">Membangun peradaban melalui literasi dan jurnalisme berkualitas.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 LPM DIGMA | Created with Rehad Edya Mecca</p>
        </div>
    </footer>
</body>
</html>
