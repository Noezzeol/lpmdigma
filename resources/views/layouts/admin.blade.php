<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - LPM DIGMA</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #5a6a72;
            --primary-dark: #3a4a52;
            --secondary: #7f8c8d;
            --accent: #f39c12;
            --bg: #f4f7f6;
            --sidebar-width: 260px;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --danger: #e74c3c;
            --success: #27ae60;
            --warning: #f1c40f;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--bg); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width); background: var(--primary); color: white;
            padding: 20px 0; display: flex; flex-direction: column; position: fixed;
            height: 100vh; z-index: 100;
        }

        .sidebar-header { padding: 0 20px 30px; display: flex; align-items: center; gap: 15px; }
        .sidebar-header img { width: 40px; border-radius: 50%; background: white; padding: 2px; }

        .nav-links { list-style: none; flex-grow: 1; overflow-y: auto; padding-top: 10px; }
        .nav-item { 
            padding: 14px 25px; cursor: pointer; transition: all 0.3s ease; 
            display: flex; align-items: center; gap: 12px; 
            color: rgba(255,255,255,0.7); text-decoration: none; 
            font-size: 14px;
            font-weight: 500;
        }
        .nav-item:hover, .nav-item.active { background: rgba(0,0,0,0.1); color: white; border-left: 4px solid var(--accent); }
        .nav-item i { width: 20px; text-align: center; }

        /* Dropdown Sidebar Styles */
        .dropdown-container { display: none; background: rgba(0,0,0,0.05); }
        .dropdown-container .nav-item { padding-left: 55px; font-size: 13px; }
        .dropdown-arrow { transition: transform 0.3s; margin-left: auto; font-size: 10px; }
        .nav-item.dropdown-active .dropdown-arrow { transform: rotate(90deg); }

        .logout-btn-container { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); margin-top: auto; }
        .logout-btn { 
            background: rgba(255,255,255,0.1); border: none; color: white; 
            cursor: pointer; font-size: 14px; transition: 0.3s; width: 100%; 
            padding: 10px; border-radius: 8px; display: flex; align-items: center; 
            justify-content: center; gap: 10px; text-decoration: none; 
        }
        .logout-btn:hover { background: var(--danger); color: white; }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); flex-grow: 1; display: flex; flex-direction: column; width: calc(100% - var(--sidebar-width)); }

        /* Top Bar */
        .topbar {
            height: 70px; background: white; display: flex; align-items: center;
            justify-content: space-between; padding: 0 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 90;
        }

        .user-profile { display: flex; align-items: center; gap: 15px; text-decoration: none; color: inherit; }
        
        /* Utility */
        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; cursor: pointer; transition: 0.3s; display: inline-flex; align-items: center; gap: 10px; border: none; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--secondary); }
        .btn-danger { background: var(--danger); color: white; }
        .btn-warning { background: var(--accent); color: white; }
        
        .card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-danger { background: #fdecea; color: #c0392b; }

        .thumb { width: 80px; height: 50px; border-radius: 6px; object-fit: cover; background: #eee; }

        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar-header h3, .nav-item span { display: none; }
            .main-content { margin-left: 70px; width: calc(100% - 70px); }
            .topbar { padding: 0 20px; }
        }
        
        @yield('styles')
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="/images/logo.png" alt="Logo">
            <h3>LPM DIGMA</h3>
        </div>
        <nav class="nav-links">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> <span>DASHBOARD</span>
            </a>
            
            <a href="{{ route('slider-images.index') }}" class="nav-item {{ request()->routeIs('slider-images.*') ? 'active' : '' }}">
                <i class="fas fa-images"></i> <span>FOTO SLIDE</span>
            </a>
 
            <!-- Dropdown Informasi Publik -->
            <div class="nav-item dropdown-trigger {{ request()->routeIs('division-images.*') || request()->routeIs('admin.team.*') || request()->routeIs('admin.leadership.*') ? 'dropdown-active' : '' }}" onclick="toggleDropdown(this)" style="cursor: pointer;">
                <i class="fas fa-info-circle"></i> <span>INFORMASI PUBLIK</span>
                <i class="fas fa-chevron-right dropdown-arrow"></i>
            </div>
            <div class="dropdown-container" style="display: {{ request()->routeIs('division-images.*') || request()->routeIs('admin.team.*') || request()->routeIs('admin.leadership.*') ? 'block' : 'none' }};">
                <a href="{{ route('division-images.index') }}" class="nav-item {{ request()->routeIs('division-images.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i> KELOLA DIVISI
                </a>
                <a href="{{ route('admin.team.index') }}" class="nav-item {{ request()->routeIs('admin.team.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> KELOLA TIM
                </a>
                <a href="{{ route('admin.leadership.edit', 'umum') }}" class="nav-item {{ request()->is('admin/leadership/umum*') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i> PIMPINAN UMUM
                </a>
                <a href="{{ route('admin.leadership.edit', 'redaksi') }}" class="nav-item {{ request()->is('admin/leadership/redaksi*') ? 'active' : '' }}">
                    <i class="fas fa-user-edit"></i> PIMPINAN REDAKSI
                </a>
            </div>
 
            <a href="{{ route('gallery-images.index') }}" class="nav-item {{ request()->routeIs('gallery-images.*') ? 'active' : '' }}">
                <i class="fas fa-photo-video"></i> <span>GALERI FOTO</span>
            </a>
            
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> <span>SETELAN WEB</span>
            </a>
        </nav>
        <div class="logout-btn-container">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h2>@yield('header_title', 'Dashboard')</h2>
            <a href="{{ route('settings') }}" class="user-profile">
                <div style="text-align: right;">
                    <strong>{{ Auth::user()->name }}</strong><br>
                    <span style="font-size: 12px; color: var(--text-light);">{{ ucfirst(Auth::user()->role) }}</span>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1a5276&color=fff" style="width: 40px; border-radius: 50%;">
            </a>
        </div>

        <div style="padding: 40px;">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    @yield('scripts')
    <script>
        function toggleDropdown(element) {
            const container = element.nextElementSibling;
            
            if (container.style.display === 'none' || container.style.display === '') {
                container.style.display = 'block';
                element.classList.add('dropdown-active');
            } else {
                container.style.display = 'none';
                element.classList.remove('dropdown-active');
            }
        }
 
        // Keep dropdown open if internal link is active
        document.addEventListener('DOMContentLoaded', () => {
            const activeSubLinks = document.querySelectorAll('.dropdown-container .nav-item.active');
            if (activeSubLinks.length > 0) {
                const container = activeSubLinks[0].parentElement;
                container.style.display = 'block';
                const trigger = container.previousElementSibling;
                trigger.classList.add('dropdown-active');
            }
        });
    </script>
</body>
</html>
