<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Presensi - LPM DIGMA</title>
    <meta name="description" content="Presensi Anggota LPM DIGMA">
    <link rel="icon" type="image/png" href="/favicon.png">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SheetJS for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    
    <style>
        :root {
            --primary: #5a6a72;
            --primary-dark: #2c3e50;
            --secondary-color: #2980b9;
            --accent-color: #f39c12;
            --success-color: #27ae60;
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
            background: #CBCBCB;
            min-height: 100vh;
        }
        
        /* Header */
        .header {
            background: #5a6a72;
            padding: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 20px;
            position: relative;
            height: 70px;
        }
        
        .nav-left, .nav-right-menu {
            display: flex;
            list-style: none;
            gap: 0;
            margin: 0;
            padding: 0;
        }
        
        .nav-left {
            position: absolute;
            left: 20px;
        }
        
        .nav-right-menu {
            position: absolute;
            right: 20px;
            align-items: center;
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
        
        .search-box {
            display: flex;
            align-items: center;
            margin-left: 15px;
        }
        
        .search-box input {
            padding: 10px 15px;
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 3px 0 0 3px;
            font-size: 14px;
            width: 160px;
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        
        .search-box input::placeholder {
            color: rgba(255,255,255,0.7);
            font-style: italic;
        }
        
        .search-box button {
            padding: 10px 14px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.5);
            border-left: none;
            border-radius: 0 3px 3px 0;
            cursor: pointer;
            color: #fff;
            font-size: 14px;
        }
        
        /* Main Content */
        .main-content {
            padding: 120px 20px 60px;
            max-width: 1100px;
            margin: 0 auto;
        }
        
        .card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            transition: max-width 0.3s ease;
        }
        
        .card.card-narrow {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .card-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .card-header h1 {
            color: var(--primary-color);
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .card-header p {
            color: var(--text-light);
            font-size: 0.95rem;
        }
        
        .card-header .icon {
            margin-bottom: 15px;
            display: flex;
            justify-content: center;
        }
        
        .card-header .icon img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        
        /* Form Section */
        .form-section {
            display: block;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .form-section.hidden {
            display: none;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .form-group label i {
            margin-right: 8px;
            color: var(--primary-color);
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(26, 82, 118, 0.1);
        }
        
        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-color: #fff;
        }
        
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(26, 82, 118, 0.4);
        }
        
        .btn-submit:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-submit i {
            margin-right: 10px;
        }
        
        .btn-view-list {
            width: 100%;
            padding: 14px;
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-view-list:hover {
            background: var(--primary-color);
            color: #fff;
        }
        
        .btn-view-list i {
            margin-right: 10px;
        }
        
        .current-time {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .current-time .time {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .current-time .date {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        /* Table Section */
        .table-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        .table-section.show {
            display: block;
        }
        
        .success-message {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-radius: 15px;
        }
        
        .success-message .icon {
            font-size: 3rem;
            color: var(--success-color);
            margin-bottom: 10px;
        }
        
        .success-message h2 {
            color: #155724;
            margin-bottom: 5px;
        }
        
        .success-message p {
            color: #155724;
            opacity: 0.8;
        }
        
        .table-stats {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .stat-item {
            background: #f8f9fa;
            padding: 12px 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-item .count {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
        }
        
        .stat-item .label {
            font-size: 12px;
            color: var(--text-light);
        }
        
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        
        .presensi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 20px;
            table-layout: fixed;
        }
        
        .presensi-table th, .presensi-table td {
            text-align: left;
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        /* Column Widths */
        .col-no { width: 50px; }
        .col-nama { width: 180px; }
        .col-nim { width: 110px; }
        .col-divisi { width: 140px; }
        .col-jabatan { width: 140px; }
        .col-status { width: 100px; text-align: center !important; }
        .col-tanggal { width: 130px; }
        .col-keterangan { flex-grow: 1; min-width: 150px; }

        .presensi-table th {
            background: var(--primary-color);
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
        }
        
        .presensi-table th:first-child {
            border-radius: 10px 0 0 0;
        }
        
        .presensi-table th:last-child {
            border-radius: 0 10px 0 0;
        }
        
        .presensi-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-hadir {
            background: #d4edda;
            color: #155724;
        }
        
        .status-izin {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-sakit {
            background: #f8d7da;
            color: #721c24;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        
        .btn-secondary {
            flex: 1;
            padding: 14px;
            background: #6c757d;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-primary {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 82, 118, 0.4);
        }
        
        .btn-success {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(39, 174, 96, 0.4);
        }
        
        /* Swipe Gesture Styles */
        #tableBody {
            display: block;
            width: 100%;
        }

        .swipe-container {
            position: relative;
            overflow: hidden;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .swipe-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            z-index: 0;
        }
        
        .swipe-bg-edit {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 50%;
            background: #27ae60;
            color: white;
            display: flex;
            align-items: center;
            padding-left: 20px;
            opacity: 0;
            transition: opacity 0.2s;
        }
        
        .swipe-bg-delete {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 50%;
            background: #e74c3c;
            color: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 20px;
            opacity: 0;
            transition: opacity 0.2s;
        }
        
        .swipe-row {
            position: relative;
            background: white;
            z-index: 1;
            cursor: grab;
            transition: transform 0.3s cubic-bezier(0.18, 0.89, 0.32, 1.28);
            user-select: none;
            touch-action: pan-y;
            display: flex;
            width: 100%;
            align-items: center;
        }
        
        .swipe-row > div {
            padding: 12px 10px;
            flex-shrink: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 14px;
        }
        
        .swipe-row.dragging {
            cursor: grabbing;
            transition: none;
        }
        
        .swipe-icon {
            font-size: 1.2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-weight: 600;
        }
        
        .swipe-icon span {
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        
        .presensi-table tbody tr {
            background: transparent !important;
        }
        
        /* Ensure table content doesn't break header */
        .presensi-table thead {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        @media (max-width: 768px) {
            .table-container {
                overflow-x: auto;
            }
            .presensi-table {
                min-width: 900px;
            }
        }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay.show {
            display: flex;
        }
        
        .modal-content {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalIn 0.3s ease;
        }
        
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .modal-header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .modal-header h2 {
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .modal-header p {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .modal-body .form-group {
            margin-bottom: 15px;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .modal-footer button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-cancel {
            background: #95a5a6;
            color: #fff;
        }
        
        .btn-cancel:hover {
            background: #7f8c8d;
        }
        
        .btn-save {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
        }
        
        .btn-save:hover {
            transform: translateY(-1px);
        }
        
        .btn-confirm-delete {
            background: #e74c3c;
            color: #fff;
        }
        
        .btn-confirm-delete:hover {
            background: #c0392b;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #fff;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-left, .nav-right-menu {
                display: none;
            }
            
            .main-content {
                padding: 100px 15px 40px;
            }
            
            .card {
                padding: 25px;
            }
            
            .table-stats {
                gap: 10px;
            }
            
            .stat-item {
                padding: 10px 15px;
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
                <li><a href="/presensi" class="active">PRESENSI</a></li>
            </ul>
            
            <div class="logo-wrapper">
                <img src="/images/logo.png" alt="Logo LPM" class="nav-logo">
            </div>
            
            <ul class="nav-right-menu">
                <li><a href="#">GALERI</a></li>
                <li><a href="#">KONTAK</a></li>
                <li class="search-box">
                    <input type="text" placeholder="ketik disini">
                    <button type="button"><i class="fas fa-search"></i></button>
                </li>
            </ul>
        </nav>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="card card-narrow" id="mainCard">
            <!-- Form Section -->
            <div class="form-section" id="formSection">
                <div class="card-header">
                    <div class="icon"><img src="{{ asset('images/icon-absen.jpg') }}" alt="Icon Absen"></div>
                    <h1>Form Presensi LPM DIGMA</h1>
                    <p>Silakan isi data untuk mencatat kehadiran Anggota LPM DIGMA</p>
                </div>
                
                <form id="presensiForm">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> NIM</label>
                        <input type="text" class="form-control" name="nim" id="nim" placeholder="Masukkan NIM" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-users"></i> Divisi</label>
                        <select class="form-control" name="divisi" id="divisi" required>
                            <option value="">-- Pilih Divisi --</option>
                            <option value="Berita">Berita</option>
                            <option value="Fotografi & Videografi">Fotografi & Videografi</option>
                            <option value="Onliner">Onliner</option>
                            <option value="Desain">Desain</option>
                            <option value="Humas">Humas</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Jabatan</label>
                        <select class="form-control" name="jabatan" id="jabatan" required>
                            <option value="">-- Pilih Jabatan --</option>
                            <option value="Ketua Umum">Ketua Umum</option>
                            <option value="Pimpinan Redaksi">Pimpinan Redaksi</option>
                            <option value="Sekretaris">Sekretaris</option>
                            <option value="Bendahara">Bendahara</option>
                            <option value="Koordinator">Koordinator</option>
                            <option value="Anggota">Anggota</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-calendar-check"></i> Status Kehadiran</label>
                        <select class="form-control" name="status" id="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-comment"></i> Keterangan (Opsional)</label>
                        <input type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Tambahkan keterangan jika diperlukan">
                    </div>
                    
                    <button type="submit" class="btn-submit" id="btnSubmit">
                        <i class="fas fa-paper-plane"></i> Kirim Presensi
                    </button>
                    <button type="button" class="btn-view-list" onclick="showTable()">
                        <i class="fas fa-list"></i> Lihat Daftar Presensi
                    </button>
                </form>
            </div>
            
            <!-- Table Section (Hidden initially) -->
            <div class="table-section" id="tableSection">
                <div class="success-message">
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                    <h2>Presensi Berhasil!</h2>
                    <p>Data kehadiran Anda telah tercatat</p>
                </div>
                
                <div class="card-header" style="margin-bottom: 20px;">
                    <h1><i class="fas fa-list-alt"></i> Daftar Presensi Hari Ini</h1>
                </div>
                
                <div class="table-stats">
                    <div class="stat-item">
                        <span class="count" id="totalCount">0</span>
                        <span class="label">Total</span>
                    </div>
                    <div class="stat-item">
                        <span class="count" id="hadirCount">0</span>
                        <span class="label">Hadir</span>
                    </div>
                    <div class="stat-item">
                        <span class="count" id="izinCount">0</span>
                        <span class="label">Izin</span>
                    </div>
                    <div class="stat-item">
                        <span class="count" id="sakitCount">0</span>
                        <span class="label">Sakit</span>
                    </div>
                </div>
                
                <div class="table-container">
                    <table class="presensi-table">
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th class="col-nama">Nama</th>
                                <th class="col-nim">NIM</th>
                                <th class="col-divisi">Divisi</th>
                                <th class="col-jabatan">Jabatan</th>
                                <th class="col-status">Status</th>
                                <th class="col-tanggal">Tanggal</th>
                                <th class="col-keterangan">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <!-- Data will be inserted here -->
                        </tbody>
                    </table>
                </div>
                
                <div class="btn-group">
                    <button class="btn-secondary" onclick="showForm()">
                        <i class="fas fa-plus"></i> Tambah Presensi Lain
                    </button>
                    <button class="btn-success" onclick="downloadExcel()">
                        <i class="fas fa-file-excel"></i> Download Excel
                    </button>
                </div>
                
                <div class="btn-group" style="margin-top: 10px;">
                    <a href="/" class="btn-primary" style="text-decoration: none; text-align: center;">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
        
        <a href="/" class="back-link" id="backLink"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    </main>
    
    <!-- Edit Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Edit Presensi</h2>
                <p>Ubah data presensi di bawah ini</p>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editIndex">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" class="form-control" id="editNama">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-id-card"></i> NIM</label>
                    <input type="text" class="form-control" id="editNim">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-users"></i> Divisi</label>
                    <select class="form-control" id="editDivisi">
                        <option value="Berita">Berita</option>
                        <option value="Fotografi & Videografi">Fotografi & Videografi</option>
                        <option value="Onliner">Onliner</option>
                        <option value="Desain">Desain</option>
                        <option value="Humas">Humas</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-user-tie"></i> Jabatan</label>
                    <select class="form-control" id="editJabatan">
                        <option value="Ketua Umum">Ketua Umum</option>
                        <option value="Pimpinan Redaksi">Pimpinan Redaksi</option>
                        <option value="Sekretaris">Sekretaris</option>
                        <option value="Bendahara">Bendahara</option>
                        <option value="Koordinator">Koordinator</option>
                        <option value="Anggota">Anggota</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-calendar-check"></i> Status Kehadiran</label>
                    <select class="form-control" id="editStatus">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-comment"></i> Keterangan</label>
                    <input type="text" class="form-control" id="editKeterangan">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeEditModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button class="btn-save" onclick="saveEdit()">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 style="color: #e74c3c;"><i class="fas fa-trash-alt"></i> Hapus Presensi</h2>
                <p>Apakah Anda yakin ingin menghapus data presensi ini?</p>
            </div>
            <div class="modal-body" style="text-align: center;">
                <p><strong id="deleteNama"></strong></p>
                <p style="color: var(--text-light);">Data yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button class="btn-confirm-delete" onclick="confirmDelete()">
                    <i class="fas fa-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
    
    <script>
        // =====================================================
        // KONFIGURASI - URL Google Apps Script
        // =====================================================
        const GOOGLE_SCRIPT_URL = 'https://script.google.com/macros/s/AKfycbwVveeOzTxiSIV4NjscoCedZ-S78GKOsUStloDJU3zSO-heqmACs7hZTGYfYDQvFiHM/exec';
        // Email tujuan: rehadedya@gmail.com
        // =====================================================
        
        // Get today's date key for localStorage
        const today = new Date().toISOString().split('T')[0];
        const STORAGE_KEY = 'presensi_' + today;
        let deleteIndex = null;
        
        // Initialize
        document.getElementById('tanggal').value = today;
        
        // Show form section
        function showForm() {
            document.getElementById('formSection').classList.remove('hidden');
            document.getElementById('tableSection').classList.remove('show');
            document.getElementById('backLink').style.display = 'block';
            document.getElementById('mainCard').classList.add('card-narrow');
            document.getElementById('presensiForm').reset();
            document.getElementById('tanggal').value = today;
        }
        
        // Show table section
        function showTable() {
            document.getElementById('formSection').classList.add('hidden');
            document.getElementById('tableSection').classList.add('show');
            document.getElementById('backLink').style.display = 'none';
            document.getElementById('mainCard').classList.remove('card-narrow');
            renderTable();
            updateStats();
        }
        
        // Get data from localStorage
        function getData() {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        }
        
        // Save data to localStorage
        function saveData(data) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        }
        
        // Render table
        function renderTable() {
            const data = getData();
            const tbody = document.getElementById('tableBody');
            
            tbody.innerHTML = data.map((item, index) => {
                const statusClass = item.status.toLowerCase();
                // Format tanggal ke format Indonesia
                const dateObj = new Date(item.tanggal);
                const tanggalFormatted = dateObj.toLocaleDateString('id-ID', { 
                    day: 'numeric', 
                    month: 'long', 
                    year: 'numeric' 
                });
                return `
                    <div class="swipe-container">
                        <div class="swipe-bg">
                            <div class="swipe-bg-edit" id="bg-edit-${index}">
                                <div class="swipe-icon">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </div>
                            </div>
                            <div class="swipe-bg-delete" id="bg-delete-${index}">
                                <div class="swipe-icon">
                                    <i class="fas fa-trash-alt"></i>
                                    <span>Hapus</span>
                                </div>
                            </div>
                        </div>
                        <div class="swipe-row" data-index="${index}" id="row-${index}">
                            <div class="col-no">${index + 1}</div>
                            <div class="col-nama">${item.nama}</div>
                            <div class="col-nim">${item.nim}</div>
                            <div class="col-divisi">${item.divisi}</div>
                            <div class="col-jabatan">${item.jabatan}</div>
                            <div class="col-status"><span class="status-badge status-${statusClass}">${item.status}</span></div>
                            <div class="col-tanggal">${tanggalFormatted}</div>
                            <div class="col-keterangan">${item.keterangan || '-'}</div>
                        </div>
                    </div>
                `;
            }).join('');
            
            initSwipeGestures();
        }
        
        // Update stats
        function updateStats() {
            const data = getData();
            const total = data.length;
            const hadir = data.filter(d => d.status === 'Hadir').length;
            const izin = data.filter(d => d.status === 'Izin').length;
            const sakit = data.filter(d => d.status === 'Sakit').length;
            
            document.getElementById('totalCount').textContent = total;
            document.getElementById('hadirCount').textContent = hadir;
            document.getElementById('izinCount').textContent = izin;
            document.getElementById('sakitCount').textContent = sakit;
        }
        
        
        // Form submission
        document.getElementById('presensiForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('btnSubmit');
            const now = new Date();
            
            // Get form data
            const formData = {
                timestamp: now.toLocaleString('id-ID'),
                nama: document.getElementById('nama').value,
                nim: document.getElementById('nim').value,
                divisi: document.getElementById('divisi').value,
                jabatan: document.getElementById('jabatan').value,
                status: document.getElementById('status').value,
                tanggal: document.getElementById('tanggal').value,
                keterangan: document.getElementById('keterangan').value,
                waktu: now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
            };
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
            
            // Save to localStorage
            const data = getData();
            data.push(formData);
            saveData(data);
            
            // Send to Google Sheets
            fetch(GOOGLE_SCRIPT_URL, {
                method: 'POST',
                mode: 'no-cors',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            })
            .then(() => {
                // Show table section after successful submission
                showTable();
            })
            .catch(error => {
                console.error('Error:', error);
                // Still show table even if Google Sheets fails
                showTable();
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Presensi';
            });
        });
        
        // Download Excel function
        function downloadExcel() {
            const data = getData();
            
            if (data.length === 0) {
                alert('Tidak ada data untuk didownload!');
                return;
            }
            
            // Prepare data for Excel
            const excelData = data.map((item, index) => ({
                'No': index + 1,
                'Nama': item.nama,
                'NIM': item.nim,
                'Divisi': item.divisi,
                'Jabatan': item.jabatan,
                'Status': item.status,
                'Tanggal': item.tanggal,
                'Waktu': item.waktu,
                'Keterangan': item.keterangan || ''
            }));
            
            // Create workbook and worksheet
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.json_to_sheet(excelData);
            
            // Set column widths
            ws['!cols'] = [
                { wch: 5 },   // No
                { wch: 25 },  // Nama
                { wch: 15 },  // NIM
                { wch: 20 },  // Divisi
                { wch: 18 },  // Jabatan
                { wch: 10 },  // Status
                { wch: 12 },  // Tanggal
                { wch: 10 },  // Waktu
                { wch: 30 }   // Keterangan
            ];
            
            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, 'Presensi');
            
            // Generate Excel file and download
            XLSX.writeFile(wb, 'Presensi_LPM_DIGMA_' + today + '.xlsx');
        }
        
        // Initialize Swipe Gestures
        function initSwipeGestures() {
            const rows = document.querySelectorAll('.swipe-row');
            const threshold = 70; // Jarak minimal untuk trigger action
            
            rows.forEach(row => {
                let startX = 0;
                let currentX = 0;
                let isDragging = false;
                const index = row.dataset.index;
                const bgEdit = document.getElementById(`bg-edit-${index}`);
                const bgDelete = document.getElementById(`bg-delete-${index}`);
                
                row.addEventListener('pointerdown', (e) => {
                    startX = e.clientX;
                    isDragging = true;
                    row.classList.add('dragging');
                    row.setPointerCapture(e.pointerId);
                });
                
                row.addEventListener('pointermove', (e) => {
                    if (!isDragging) return;
                    
                    currentX = e.clientX - startX;
                    
                    // Batasi swipe agar tidak terlalu jauh
                    if (Math.abs(currentX) > 150) {
                        currentX = currentX > 0 ? 150 + (currentX - 150) * 0.2 : -150 + (currentX + 150) * 0.2;
                    }
                    
                    row.style.transform = `translateX(${currentX}px)`;
                    
                    // Tampilkan background sesuai arah
                    if (currentX > 10) { // Swipe Kanan (Edit)
                        bgEdit.style.opacity = Math.min(Math.abs(currentX) / threshold, 1);
                        bgDelete.style.opacity = 0;
                    } else if (currentX < -10) { // Swipe Kiri (Hapus)
                        bgDelete.style.opacity = Math.min(Math.abs(currentX) / threshold, 1);
                        bgEdit.style.opacity = 0;
                    } else {
                        bgEdit.style.opacity = 0;
                        bgDelete.style.opacity = 0;
                    }
                });
                
                row.addEventListener('pointerup', (e) => {
                    if (!isDragging) return;
                    isDragging = false;
                    row.classList.remove('dragging');
                    
                    if (currentX > threshold) {
                        // Swipe Kanan -> Edit
                        row.style.transform = 'translateX(100%)';
                        setTimeout(() => {
                            openEditModal(index);
                            resetRowPos(row, bgEdit, bgDelete);
                        }, 200);
                    } else if (currentX < -threshold) {
                        // Swipe Kiri -> Hapus
                        row.style.transform = 'translateX(-100%)';
                        setTimeout(() => {
                            openDeleteModal(index);
                            resetRowPos(row, bgEdit, bgDelete);
                        }, 200);
                    } else {
                        // Kembali ke posisi awal
                        resetRowPos(row, bgEdit, bgDelete);
                    }
                });
                
                row.addEventListener('pointercancel', () => {
                    if (!isDragging) return;
                    isDragging = false;
                    row.classList.remove('dragging');
                    resetRowPos(row, bgEdit, bgDelete);
                });
            });
        }
        
        function resetRowPos(row, bgEdit, bgDelete) {
            row.style.transform = 'translateX(0)';
            if (bgEdit) bgEdit.style.opacity = 0;
            if (bgDelete) bgDelete.style.opacity = 0;
        }
        
        // Open Edit Modal
        function openEditModal(index) {
            const data = getData();
            const item = data[index];
            
            document.getElementById('editIndex').value = index;
            document.getElementById('editNama').value = item.nama;
            document.getElementById('editNim').value = item.nim;
            document.getElementById('editDivisi').value = item.divisi;
            document.getElementById('editJabatan').value = item.jabatan;
            document.getElementById('editStatus').value = item.status;
            document.getElementById('editKeterangan').value = item.keterangan || '';
            
            document.getElementById('editModal').classList.add('show');
        }
        
        // Close Edit Modal
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('show');
        }
        
        // Save Edit
        function saveEdit() {
            const index = parseInt(document.getElementById('editIndex').value);
            const data = getData();
            
            data[index].nama = document.getElementById('editNama').value;
            data[index].nim = document.getElementById('editNim').value;
            data[index].divisi = document.getElementById('editDivisi').value;
            data[index].jabatan = document.getElementById('editJabatan').value;
            data[index].status = document.getElementById('editStatus').value;
            data[index].keterangan = document.getElementById('editKeterangan').value;
            
            saveData(data);
            renderTable();
            updateStats();
            closeEditModal();
            
            // Show success notification
            alert('Data presensi berhasil diperbarui!');
        }
        
        // Open Delete Modal
        function openDeleteModal(index) {
            const data = getData();
            deleteIndex = index;
            document.getElementById('deleteNama').textContent = data[index].nama + ' (' + data[index].nim + ')';
            document.getElementById('deleteModal').classList.add('show');
        }
        
        // Close Delete Modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
            deleteIndex = null;
        }
        
        // Confirm Delete
        function confirmDelete() {
            if (deleteIndex !== null) {
                const data = getData();
                data.splice(deleteIndex, 1);
                saveData(data);
                renderTable();
                updateStats();
                closeDeleteModal();
                
                // Show success notification
                alert('Data presensi berhasil dihapus!');
            }
        }
        
        // Close modals when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });
        
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
        

    </script>
</body>
</html>
