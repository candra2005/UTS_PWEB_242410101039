<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NetManage')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            overflow-x: hidden;
        }
        .bg-dark-custom {
            background-color: #111827 !important;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 280px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
        }
        .main-content {
            flex-grow: 1;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .topbar {
            height: 70px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }
        .search-bar {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            width: 300px;
            border: none;
            outline: none;
        }
        .active-link {
            background-color: rgba(16, 185, 129, 0.1) !important;
            color: #10b981 !important;
            font-weight: 600;
            border-right: 3px solid #10b981;
            border-radius: 0;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
        }
        .logo-box {
            background: rgba(16, 185, 129, 0.2);
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        .sidebar-overlay.show {
            display: block;
        }
        /* Mobile adjustment */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <div class="wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <x-navbar :username="$username ?? 'Guest'" />

        <div class="main-content">
            <div class="topbar">
                <div class="d-flex align-items-center">
                    <button class="btn btn-light d-md-none me-3" id="sidebarToggle">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <h5 class="fw-bold text-dark mb-0 d-none d-md-block">Sistem Pengelolaan Perangkat Jaringan</h5>
                    <h5 class="fw-bold text-dark mb-0 d-md-none">NetManage</h5>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('profile', ['username' => $username ?? 'Guest']) }}" class="d-flex align-items-center gap-2 text-decoration-none">
                        <img src="{{ asset('images/avatar.png') }}" alt="" width="35" class="rounded-circle bg-secondary">
                        <div class="d-none d-md-block" style="line-height: 1.2;">
                            <div class="fw-semibold text-dark" style="font-size: 0.9rem;">{{ $username ?? 'Guest' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Admin</div>
                        </div>
                    </a>
                </div>
            </div>

            <main class="p-4 flex-grow-1">
                @yield('content')
            </main>

            <x-footer />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        });

        overlay?.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>
    @yield('scripts')
</body>
</html>
