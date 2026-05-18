<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LPM DIGMA</title>
    <meta name="description" content="LPM DIGMA">
    <link rel="icon" type="image/png" href="/favicon.png">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #5a6a72;
            --primary-dark: #455056; 
            --secondary-color: #3a4a52; 
            --accent-color: #f39c12;
            --dark-color: #2c3338;
            --light-color: #f8f9fa;
            --text-dark: #2c3338;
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
        }
        
        /* Header & Navigation */
        .header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: #5a6a72;
            padding: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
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
        
        .nav-left a:hover,
        .nav-right-menu a:hover {
            color: #aed6f1;
        }
        
        .nav-left a.active,
        .nav-right-menu a.active {
            color: #fff;
        }
        
        .nav-left a.active::after,
        .nav-right-menu a.active::after {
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

        .nav-btn-auth::after {
            display: none !important;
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
        
        .hero-search {
            margin: 0 auto 30px;
            max-width: 500px;
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 5px 5px 5px 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .hero-search:focus-within {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.02);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .hero-search input {
            flex-grow: 1;
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            outline: none;
            padding: 10px 0;
        }

        .hero-search input::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        .hero-search button {
            background: #7f8c8d;
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-search button:hover {
            background: #95a5a6;
        }
        
        .search-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
        }
        
        /* Hero Section */
        .hero {
            position: relative;
            height: 100vh;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #2c3e50;
        }
        
        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }
        
        .hero-slides-wrapper {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.8s cubic-bezier(0.645, 0.045, 0.355, 1);
        }
        
        .hero-slide {
            flex: 0 0 100%;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        
        .hero-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(26, 82, 118, 0.7), rgba(41, 128, 185, 0.5));
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #fff;
            padding: 0 20px;
            max-width: 800px;
        }
        
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        
        .hero-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 40px;
        }
        
        .hero-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .hero-dot.active {
            background: #fff;
            transform: scale(1.3);
            border-color: var(--accent-color);
        }
        
        /* Newsletter Section */
        .newsletter {
            background: linear-gradient(135deg, #2c4a5e, #1a5276);
            padding: 40px 20px;
        }
        
        .newsletter-container {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }
        
        .newsletter h3 {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 500;
        }
        
        .newsletter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .newsletter-form input {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            min-width: 280px;
        }
        
        .newsletter-form button {
            padding: 12px 30px;
            background: var(--accent-color);
            border: none;
            border-radius: 4px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .newsletter-form button:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }
        
        /* About Section */
        .about {
            padding: 80px 20px;
            background: #f8f9fa;
        }
        
        .about-container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .about p {
            color: var(--text-light);
            margin-bottom: 20px;
            text-align: justify;
        }
        
        /* Video Highlight Section */
        .video-highlight {
            padding: 60px 20px;
            background: #fff;
        }
        
        .video-wrapper {
            max-width: 750px;
            margin: 0 auto;
            width: 100%;
        }
        
        .video-container {
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* 16:9 strictly */
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            background: #000;
            cursor: pointer;
        }
        
        .video-container iframe,
        .video-thumbnail,
        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        .video-thumbnail {
            object-fit: cover;
            z-index: 1;
        }

        .video-overlay {
            background: linear-gradient(135deg, rgba(26, 82, 118, 0.7), rgba(41, 128, 185, 0.5));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
            z-index: 2;
            transition: all 0.5s ease;
        }

        .video-container.playing .video-thumbnail,
        .video-container.playing .video-overlay {
            opacity: 0;
            pointer-events: none;
        }
        
        .video-badge {
            display: flex;
            gap: 5px;
            margin-bottom: 12px;
        }
        
        .video-badge span {
            background: rgba(255,255,255,0.2);
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .video-overlay h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 10px;
            line-height: 1.2;
            padding: 0 15px;
        }

        .video-overlay p {
            font-size: 1rem;
            opacity: 0.8;
            margin-bottom: 20px;
        }
        
        .play-btn {
            width: 65px;
            height: 65px;
            background: var(--accent-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(243, 156, 18, 0.4);
        }
        
        .play-btn:hover {
            transform: scale(1.1);
        }
        
        .play-btn i {
            font-size: 24px;
            color: #fff;
            margin-left: 3px;
        }
        
        /* Principal Section */
        .principal {
            padding: 80px 20px;
            background: #f8f9fa;
        }
        
        .principal-container {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 50px;
            align-items: start;
        }
        
        .principal-image {
            position: relative;
        }
        
        .principal-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }
        
        .principal-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: 20px;
            bottom: 20px;
            border: 3px solid var(--primary-color);
            border-radius: 10px;
            z-index: -1;
        }
        
        .principal-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .principal-content h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .principal-content p {
            color: var(--text-light);
            margin-bottom: 20px;
            text-align: justify;
            font-style: italic;
        }
        
        .principal-content p:first-of-type::before {
            content: '"';
            font-size: 3rem;
            color: var(--primary-color);
            font-family: 'Playfair Display', serif;
            line-height: 0;
            margin-right: 10px;
        }
        
        .principal-name {
            margin-top: 30px;
            font-style: normal !important;
            color: var(--text-dark) !important;
        }
        
        .principal-name strong {
            display: block;
            font-size: 1.1rem;
            color: var(--primary-color);
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, #3a4a52, #5a6a72);
            padding: 60px 20px 30px;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 100'%3E%3Cpath fill='%23f8f9fa' d='M0,50 C360,100 720,0 1080,50 C1260,75 1380,85 1440,100 L1440,0 L0,0 Z'/%3E%3C/svg%3E") no-repeat center/cover;
        }
        
        .footer-container {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            position: relative;
            z-index: 1;
            margin-top: 50px;
        }
        
        .footer-info {
            color: #fff;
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
        
        .footer-contact i {
            width: 20px;
            margin-top: 3px;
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
        
        .footer-form h3 {
            color: #fff;
            font-size: 1.3rem;
            margin-bottom: 25px;
        }
        
        .footer-form input,
        .footer-form textarea {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 5px;
            margin-bottom: 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        
        .footer-form textarea {
            height: 100px;
            resize: none;
        }
        
        .footer-form p {
            color: rgba(255,255,255,0.8);
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .footer-form button {
            padding: 12px 30px;
            background: var(--accent-color);
            border: none;
            border-radius: 5px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .footer-form button:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }
        
        .footer-bottom {
            max-width: 1100px;
            margin: 40px auto 0;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            position: relative;
            z-index: 1;
        }
        
        .footer-bottom p {
            color: rgba(255,255,255,0.7);
            font-size: 13px;
        }
        
        .footer-bottom-links {
            display: flex;
            gap: 20px;
        }
        
        .footer-bottom-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 13px;
            padding: 8px 20px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .footer-bottom-links a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .principal-container {
                grid-template-columns: 1fr;
            }
            
            .principal-image {
                max-width: 300px;
                margin: 0 auto;
            }
            
            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <ul class="nav-left">
                <li><a href="#" class="active">HOME</a></li>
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
                <li><a href="{{ route('gallery') }}">GALERI</a></li>
                <li><a href="#">KONTAK</a></li>
                @auth
                    <li><a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('settings') }}" class="nav-btn-auth">DASHBOARD</a></li>
                @else
                    <li><a href="/login" class="nav-btn-auth">LOGIN</a></li>
                @endauth
            </ul>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <section class="hero" id="hero-slider-main">
        <div class="hero-slider">
            <div class="hero-slides-wrapper" id="hero-slides">
                @forelse($sliders as $slide)
                    <div class="hero-slide" style="background-image: url('{{ asset($slide->image_path) }}');"></div>
                @empty
                    <div class="hero-slide" style="background-image: url('/images/slider/slide1.jpg');"></div>
                    <div class="hero-slide" style="background-image: url('/images/slider/slide2.jpg');"></div>
                    <div class="hero-slide" style="background-image: url('/images/slider/slide3.jpg');"></div>
                @endforelse
            </div>
        </div>
        
        <div class="hero-content">
            <div class="hero-search">
                <input type="text" placeholder="Cari informasi di LPM DIGMA...">
                <button type="button"><i class="fas fa-search"></i></button>
            </div>
            <h1>LPM DIGMA</h1>
            <h3>LPM DIGMA (Lembaga Pers Mahasiswa Digdaya Mahasiswa)</h3>
            <p>Adalah unit kegiatan mahasiswa di Politeknik Negeri Tanah Laut (POLITALA) yang bergerak di bidang jurnalistik, literasi, dan penerbitan. LPM DIGMA berfungsi sebagai wadah informasi, edukasi, dan berita kampus yang aktul, edukatif, serta informatif bagi mahasiswa dan civitas akademika.</p>
            
            <div class="hero-dots" id="hero-dots">
                @if($sliders->count() > 0)
                    @foreach($sliders as $index => $slide)
                        <span class="hero-dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}"></span>
                    @endforeach
                @else
                    <span class="hero-dot active" data-index="0"></span>
                    <span class="hero-dot" data-index="1"></span>
                    <span class="hero-dot" data-index="2"></span>
                @endif
            </div>
        </div>
    </section>
    
    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="newsletter-container">
            <h3>Dapatkan Update Berita Terbaru Kami</h3>
            <form class="newsletter-form">
                <input type="email" placeholder="Your.email@email.com">
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-container">
            <h2 class="section-title">Tentang Kami ...</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco lab. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
        </div>
    </section>
    
    <section class="video-highlight">
        <div class="video-wrapper">
            <div class="video-container" id="video-player-container" onclick="playYoutubeVideo('{{ $settings['video_youtube_id'] ?? 'N-YBduJt9l0' }}')">
                <!-- Iframe starts hidden/inactive -->
                <div id="youtube-placeholder"></div>
                
                <img src="https://img.youtube.com/vi/{{ $settings['video_youtube_id'] ?? 'N-YBduJt9l0' }}/maxresdefault.jpg" alt="Video Thumbnail" class="video-thumbnail">
                
                <div class="video-overlay" id="video-overlay-item">
                    <div class="video-badge">
                        <span>YOUTUBE</span>
                        <span>LPM DIGMA</span>
                    </div>
                    <h2>Apasih UKM LPM DIGMA itu?</h2>
                    <p>Silakan klik untuk memutar video</p>
                    <div class="play-btn">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function playYoutubeVideo(videoId) {
            const container = document.getElementById('video-player-container');
            const placeholder = document.getElementById('youtube-placeholder');
            
            // Add playing class to hide overlay
            container.classList.add('playing');
            
            // Insert iframe only when clicked
            placeholder.innerHTML = `
                <iframe 
                    src="https://www.youtube.com/embed/${videoId}?autoplay=1" 
                    title="YouTube video player" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    allowfullscreen>
                </iframe>
            `;
        }
    </script>
    
    <!-- Principal Section -->
    <section class="principal" id="principal">
        <div class="principal-container">
            <div class="principal-image">
                <img src="{{ isset($settings['sambutan_image']) ? asset($settings['sambutan_image']) : '/images/kepala-sekolah.jpg' }}" alt="Foto Sambutan">
            </div>
            <div class="principal-content">
                <h2>{{ $settings['sambutan_heading'] ?? 'Prakata Pimpinan' }}</h2>
                <p>{{ $settings['sambutan_content'] ?? 'Selamat datang di website resmi LPM DIGMA. Kami berkomitmen untuk menyajikan informasi yang akurat dan edukatif bagi seluruh civitas akademika.' }}</p>
                <p class="principal-name">{{ $settings['sambutan_signature_name'] ?? 'Nama Pimpinan' }}<br><strong>{{ $settings['sambutan_signature_title'] ?? 'Pimpinan Umum' }}</strong></p>
            </div>
        </div>
    </section>
    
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
                    <li>
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp: +62 878-3061-4075</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>pesantrenloremipsumdolor@gmail.com</span>
                    </li>
                    <li>
                        <i class="fas fa-globe"></i>
                        <span>www.pesantrenloremipsumdolor.com</span>
                    </li>
                </ul>
                
                <div class="social-links">
                    <a href="https://www.facebook.com/share/1KeVXDb229/?mibextid=wwXIfr" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/lpmdigma?igsh=N3BtbTJoM2pjbmNn" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com/@lpmdigma?si=z-A1K6r8GF1fiTJs" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.tiktok.com/@lpmdigma?_r=1&_t=ZS-93YtyLl765i" target="_blank"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            <div class="footer-form">
                <h3>Ada Pertanyaan ?</h3>
                <input type="email" placeholder="Email">
                <input type="text" placeholder="Your Name">
                <textarea placeholder="Your Message"></textarea>
                <button type="submit">Kirim</button>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>2026 | Created with Rehad Edya Mecca</p>
            <div class="footer-bottom-links">
                <a href="#">Update in late</a>
                <a href="#">Report</a>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.getElementById('hero-slides');
            const dots = document.querySelectorAll('.hero-dot');
            const totalSlides = dots.length;
            let currentSlide = 0;
            let autoPlayInterval;
            
            // Auto Play Function
            const startAutoPlay = () => {
                autoPlayInterval = setInterval(() => {
                    currentSlide = (currentSlide + 1) % totalSlides;
                    updateSlider();
                }, 5000);
            };
            
            const stopAutoPlay = () => {
                clearInterval(autoPlayInterval);
            };
            
            // Update Slider View
            const updateSlider = () => {
                wrapper.style.transform = `translateX(-${currentSlide * 100}%)`;
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                });
            };
            
            // Dots Navigation
            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    currentSlide = parseInt(dot.dataset.index);
                    updateSlider();
                    stopAutoPlay();
                    startAutoPlay();
                });
            });
            
            // Swipe Support (Pointer Events)
            let startX = 0;
            let isDragging = false;
            const heroSection = document.getElementById('hero-slider-main');
            
            heroSection.addEventListener('pointerdown', (e) => {
                startX = e.clientX;
                isDragging = true;
                stopAutoPlay();
            });
            
            heroSection.addEventListener('pointermove', (e) => {
                if (!isDragging) return;
                const diff = e.clientX - startX;
                // Visual feedback during drag (optional but nice)
                // wrapper.style.transition = 'none';
                // wrapper.style.transform = `translateX(calc(-${currentSlide * 100}% + ${diff}px))`;
            });
            
            heroSection.addEventListener('pointerup', (e) => {
                if (!isDragging) return;
                isDragging = true; // reset late
                const diff = e.clientX - startX;
                const threshold = 100;
                
                // Restore transition
                wrapper.style.transition = 'transform 0.8s cubic-bezier(0.645, 0.045, 0.355, 1)';
                
                if (diff < -threshold) { // Swipe Left -> Next
                    currentSlide = Math.min(currentSlide + 1, totalSlides - 1);
                } else if (diff > threshold) { // Swipe Right -> Prev
                    currentSlide = Math.max(currentSlide - 1, 0);
                }
                
                updateSlider();
                isDragging = false;
                startAutoPlay();
            });
            
            heroSection.addEventListener('pointercancel', () => {
                if (!isDragging) return;
                isDragging = false;
                updateSlider();
                startAutoPlay();
            });
            
            // Initialize
            startAutoPlay();
        });
    </script>
</body>
</html>
