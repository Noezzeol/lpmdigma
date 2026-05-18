<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri - LPM DIGMA</title>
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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fff; color: #2c3e50; }

        .header { background: #5a6a72; box-shadow: 0 2px 10px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 1000; }
        .nav-container { max-width: 1400px; margin: 0 auto; display: flex; justify-content: center; align-items: center; padding: 0 40px; position: relative; height: 70px; }
        .nav-left, .nav-right-menu { display: flex; list-style: none; gap: 15px; margin: 0; padding: 0; }
        .nav-left { position: absolute; left: 40px; }
        .nav-right-menu { position: absolute; right: 40px; align-items: center; }
        .nav-left a, .nav-right-menu a {
            color: #fff; text-decoration: none; padding: 25px 18px; font-size: 15px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px; transition: all 0.3s ease; display: block;
        }
        .nav-left a:hover, .nav-right-menu a:hover { color: #aed6f1; }
        .logo-wrapper { width: 80px; height: 80px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; position: relative; top: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); z-index: 10; }
        .nav-logo { width: 65px; height: 65px; object-fit: contain; }
        
        .page-hero { height: 300px; background: linear-gradient(rgba(90, 106, 114, 0.85), rgba(90, 106, 114, 0.85)), url('/images/slider/slide4.jpg') center/cover; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #fff; text-align: center; }
        .page-hero h1 { font-family: 'Playfair Display', serif; font-size: 3rem; margin-bottom: 15px; }

        .gallery-section { max-width: 1200px; margin: 0 auto; padding: 80px 20px; }
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .gallery-item { border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; position: relative; cursor: pointer; height: 250px; }
        .gallery-item:hover { transform: translateY(-10px); box-shadow: 0 15px 45px rgba(0,0,0,0.1); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; }
        .gallery-info { position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: #fff; opacity: 0; transition: 0.3s; }
        .gallery-item:hover .gallery-info { opacity: 1; }
        .gallery-category { font-size: 12px; font-weight: 700; color: var(--accent-color); text-transform: uppercase; margin-bottom: 5px; display: block; }
        
        .footer { background: linear-gradient(135deg, #3a4a52, #5a6a72); padding: 60px 20px 30px; color: #fff; margin-top: 60px; }
        .footer-container { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 50px; }
        .footer-logo { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .footer-logo img { width: 60px; height: 60px; border-radius: 50%; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 40px; padding-top: 25px; text-align: center; font-size: 14px; opacity: 0.7; }

        @media (max-width: 768px) {
            .nav-left, .nav-right-menu { display: none; }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <ul class="nav-left">
                <li><a href="/">HOME</a></li>
                <li><a href="{{ route('divisi') }}">DIVISI</a></li>
            </ul>
            <a href="/" class="logo-wrapper">
                <img src="/images/logo.png" alt="Logo" class="nav-logo">
            </a>
            <ul class="nav-right-menu">
                <li><a href="{{ route('gallery') }}" class="active">GALERI</a></li>
                <li><a href="/login" class="nav-btn-auth">LOGIN</a></li>
            </ul>
        </nav>
    </header>

    <section class="page-hero">
        <h1>Galeri Dokumentasi</h1>
        <p>Momen dan jejak langkah LPM DIGMA dalam bingkai visual.</p>
    </section>

    <main class="gallery-section">
        <div class="gallery-grid">
            @forelse($images as $img)
            <div class="gallery-item">
                <img src="{{ asset($img->image_path) }}" alt="{{ $img->title }}">
                <div class="gallery-info">
                    <span class="gallery-category">{{ $img->category ?? 'Umum' }}</span>
                    <h3 style="font-size: 16px;">{{ $img->title }}</h3>
                </div>
            </div>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 100px 0; color: #7f8c8d;">
                <i class="fas fa-camera" style="font-size: 4rem; opacity: 0.2; margin-bottom: 20px; display: block;"></i>
                <p>Belum ada foto dalam galeri.</p>
            </div>
            @endforelse
        </div>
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
