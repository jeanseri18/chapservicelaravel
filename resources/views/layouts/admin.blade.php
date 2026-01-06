<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - ChapService')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2F1E6F 0%, #1a0f3d 100%);
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(247, 85, 8, 0.5);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #F75508 0%, #ff6b2b 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(247, 85, 8, 0.3);
        }

        .sidebar-header h2 {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .sidebar-header p {
            font-size: 13px;
            opacity: 0.7;
            padding-left: 52px;
        }

        .nav-menu {
            list-style: none;
            padding: 10px 0;
        }

        .nav-section {
            margin: 25px 0 10px;
        }

        .nav-section h3 {
            color: rgba(247, 85, 8, 0.9);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            margin-bottom: 10px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-section h3::before {
            content: '';
            width: 3px;
            height: 12px;
            background: #F75508;
            border-radius: 2px;
        }

        .nav-item {
            margin-bottom: 3px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: rgba(247, 85, 8, 0.1);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-link:hover::before {
            width: 100%;
        }

        .nav-link:hover i {
            transform: scale(1.1);
            color: #F75508;
        }

        .nav-link.active {
            background: rgba(247, 85, 8, 0.15);
            color: white;
            border-left-color: #F75508;
            font-weight: 500;
        }

        .nav-link.active i {
            color: #F75508;
        }

        .nav-link i {
            margin-right: 12px;
            width: 20px;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            background: #f8f9fa;
            transition: margin-left 0.3s ease;
        }

        .top-bar {
            background: white;
            padding: 18px 30px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #2F1E6F;
            cursor: pointer;
            padding: 5px;
        }

        .top-bar h1 {
            color: #2F1E6F;
            font-size: 26px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .breadcrumb {
            display: flex;
            gap: 8px;
            font-size: 14px;
            color: #6c757d;
            margin-top: 5px;
        }

        .breadcrumb a {
            color: #6c757d;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: #F75508;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notifications {
            position: relative;
            cursor: pointer;
        }

        .notification-icon {
            font-size: 20px;
            color: #6c757d;
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 10px;
            padding: 2px 6px;
            font-size: 11px;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .user-info:hover {
            background: #f8f9fa;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F75508 0%, #ff6b2b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #2F1E6F;
        }

        .user-role {
            font-size: 12px;
            color: #6c757d;
        }

        .logout-btn {
            background: linear-gradient(135deg, #F75508 0%, #e04400 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(247, 85, 8, 0.2);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(247, 85, 8, 0.3);
        }

        .content {
            padding: 30px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.active {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .top-bar h1 {
                font-size: 20px;
            }

            .user-details {
                display: none;
            }

            .content {
                padding: 20px 15px;
            }

            .breadcrumb {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .top-bar {
                padding: 15px;
            }

            .logout-btn span {
                display: none;
            }

            .notifications {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Overlay for mobile -->
        <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
            
                    <h2>ChapService</h2>
                                  

                </div>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Tableau de bord
                    </a>
                </li>

                <div class="nav-section">
                    <h3>Gestion des contenus</h3>
                </div>

                <li class="nav-item">
                    <a href="{{ route('admin.type-services.index') }}" class="nav-link {{ request()->routeIs('admin.type-services.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i> Types de services
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.type-magasins.index') }}" class="nav-link {{ request()->routeIs('admin.type-magasins.*') ? 'active' : '' }}">
                        <i class="fas fa-store"></i> Types de magasins
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <i class="fas fa-bolt"></i> Services
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.service-offres.index') }}" class="nav-link {{ request()->routeIs('admin.service-offres.*') ? 'active' : '' }}">
                        <i class="fas fa-bullseye"></i> Offres de services
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.magasin-produits.index') }}" class="nav-link {{ request()->routeIs('admin.magasin-produits.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Produits magasin
                    </a>
                </li>

                <div class="nav-section">
                    <h3>Gestion des opérations</h3>
                </div>

                <li class="nav-item">
                    <a href="{{ route('admin.prestations.index') }}" class="nav-link {{ request()->routeIs('admin.prestations.*') ? 'active' : '' }}">
                        <i class="fas fa-tools"></i> Prestations
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.commandes-magasin.index') }}" class="nav-link {{ request()->routeIs('admin.commandes-magasin.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i> Commandes magasin
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.paiements.index') }}" class="nav-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
                        <i class="fas fa-credit-card"></i> Paiements
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <!-- <h1>@yield('page-title', 'Tableau de bord')</h1> -->
                    </div>
                </div>
                <div class="user-menu">

                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-details">
                            <span class="user-name">Admin</span>
                            <span class="user-role">Administrateur</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>
            </header>

            <div class="content">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        // Close sidebar when clicking on a link on mobile
        if (window.innerWidth <= 768) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    toggleSidebar();
                });
            });
        }

        // Close sidebar on window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('open');
                document.querySelector('.sidebar-overlay').classList.remove('active');
            }
        });
    </script>
</body>
</html>