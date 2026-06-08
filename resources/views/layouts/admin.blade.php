<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — ChapService')</title>
    @include('layouts.partials.chap-admin-head')
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body.chap-admin-ui {
            --cream: #ffffff;
            --cream-dark: #e9ecef;
            background: var(--cream);
            min-height: 100vh;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 272px;
            background: var(--sidebar-bg);
            color: var(--white);
            padding: 1.25rem 0 2rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.18);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
            pointer-events: none;
            z-index: 0;
        }

        .sidebar > * { position: relative; z-index: 1; }

        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.06); }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(242, 69, 1, 0.45);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 0 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-container img {
            height: 48px;
            width: auto;
            border-radius: 10px;
        }

        .nav-menu { list-style: none; padding: 0.5rem 0; }

        .nav-section { margin: 1.35rem 0 0.65rem; }

        .nav-section h3 {
            color: rgba(255, 255, 255, 0.55);
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            font-weight: 700;
            margin-bottom: 0.5rem;
            padding: 0 1.25rem;
            font-family: 'Outfit', sans-serif;
        }

        .nav-item { margin-bottom: 2px; }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.7rem 1.25rem;
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            border-radius: 0 10px 10px 0;
            margin-right: 0.65rem;
            font-size: 0.9rem;
            font-weight: 500;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            color: var(--white);
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-link:hover i { color: var(--orange); }

        .nav-link.active {
            background: rgba(242, 69, 1, 0.18);
            color: var(--white);
            border-left-color: var(--orange);
            font-weight: 600;
        }

        .nav-link.active i { color: var(--orange); }

        .nav-link i {
            margin-right: 0.65rem;
            width: 1.25rem;
            text-align: center;
            transition: color 0.2s;
        }

        .main-content {
            flex: 1;
            margin-left: 272px;
            background: var(--cream);
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        .top-bar {
            background: #ffffff;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            padding: 1rem 1.75rem;
            border-bottom: 1px solid var(--cream-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .menu-toggle {
            display: none;
            background: var(--cream);
            border: 1px solid var(--line);
            border-radius: 10px;
            font-size: 1.15rem;
            color: var(--ink);
            cursor: pointer;
            padding: 0.45rem 0.65rem;
            transition: background 0.2s;
        }

        .menu-toggle:hover { background: var(--cream-dark); }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .notifications { display: none; }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.35rem 0.65rem;
            border-radius: 12px;
            transition: background 0.2s;
        }

        .user-info:hover { background: rgba(32, 36, 44, 0.06); }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--orange);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1rem;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .user-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--ink);
            font-family: 'Outfit', sans-serif;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--muted);
        }

        .logout-btn {
            background: var(--orange);
            color: var(--white) !important;
            border: none;
            padding: 0.55rem 1.15rem;
            border-radius: 999px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            box-shadow: 0 4px 16px rgba(242, 69, 1, 0.35);
        }

        .logout-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(242, 69, 1, 0.4);
            color: var(--white) !important;
        }

        .user-dropdown { position: relative; z-index: 200; }

        .user-dropdown-trigger {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: transparent;
            border: none;
            padding: 0.35rem 0.65rem;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.2s;
            text-align: left;
        }

        .user-dropdown-trigger:hover,
        .user-dropdown-trigger:focus-visible,
        .user-dropdown-trigger.show {
            background: rgba(32, 36, 44, 0.06);
            outline: none;
        }

        .user-dropdown-trigger.dropdown-toggle::after { display: none; }

        .user-dropdown-trigger .caret-icon {
            color: var(--muted);
            font-size: 0.7rem;
            margin-left: 0.15rem;
        }

        .chap-user-dropdown {
            min-width: 220px;
            border-radius: 14px;
            border: 1px solid var(--line);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
            padding: 0.4rem;
            margin-top: 0.5rem !important;
        }

        .chap-user-dropdown .dropdown-item {
            border-radius: 10px;
            padding: 0.55rem 0.85rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--ink);
        }

        .chap-user-dropdown .dropdown-item:hover {
            background: rgba(242, 69, 1, 0.1);
            color: var(--ink);
        }

        .chap-user-dropdown .dropdown-item i {
            width: 1.1rem;
            text-align: center;
            color: var(--orange);
        }

        .chap-user-dropdown .dropdown-item.text-danger i { color: #dc3545; }

        .chap-user-dropdown .dropdown-divider {
            margin: 0.35rem 0;
            border-color: var(--line);
        }

        .chap-user-dropdown form { margin: 0; }

        .chap-user-dropdown button.dropdown-item {
            width: 100%;
            text-align: left;
            background: none;
            border: none;
        }

        .content {
            padding: clamp(1.25rem, 3vw, 2rem);
            animation: chapFadeIn 0.35s ease;
        }

        @keyframes chapFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(32, 36, 44, 0.35);
            z-index: 999;
            backdrop-filter: blur(2px);
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.active { display: block; }
            .main-content { margin-left: 0; }
            .menu-toggle { display: inline-flex; align-items: center; justify-content: center; }
            .user-details { display: none; }
        }

        @media (max-width: 480px) {
            .top-bar { padding: 0.85rem 1rem; }
            .logout-btn span { display: none; }
            .logout-btn { padding: 0.55rem 0.85rem; }
            .user-dropdown-trigger .caret-icon { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body class="chap-admin-ui">
    <div class="admin-layout">
        <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <img src="/logo.png" alt="ChapService">
                </div>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Tableau de bord
                    </a>
                </li>

                <div class="nav-section">
                    <h3>Administration</h3>
                </div>

                <li class="nav-item">
                    <a href="{{ route('admin.admins.index') }}" class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                        <i class="fas fa-user-shield"></i> Administrateurs
                    </a>
                </li>

                <div class="nav-section">
                    <h3>Services</h3>
                </div>

                <li class="nav-item">
                    <a href="{{ route('admin.type-services.index') }}" class="nav-link {{ request()->routeIs('admin.type-services.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i> Types de services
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

                <div class="nav-section">
                    <h3>Magasins</h3>
                </div>

                <li class="nav-item">
                    <a href="{{ route('admin.type-magasins.index') }}" class="nav-link {{ request()->routeIs('admin.type-magasins.*') ? 'active' : '' }}">
                        <i class="fas fa-store"></i> Types de magasins
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.magasins.index') }}" class="nav-link {{ request()->routeIs('admin.magasins.*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i> Magasins
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.magasin-produits.index') }}" class="nav-link {{ request()->routeIs('admin.magasin-produits.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Produits magasin
                    </a>
                </li>

                <div class="nav-section">
                    <h3>Opérations</h3>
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
            </ul>
        </nav>

        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-left">
                    <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Menu">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                @php
                    $authUser = auth()->user();
                    $roleLabel = $authUser && $authUser->role === 'admin'
                        ? $authUser->adminRoleLabel()
                        : 'Client';
                @endphp
                <div class="user-menu">
                    <div class="dropdown user-dropdown">
                        <button type="button" class="dropdown-toggle user-dropdown-trigger"
                                data-bs-toggle="dropdown"
                                aria-expanded="false" aria-label="Menu compte">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="user-details">
                                <span class="user-name">{{ $authUser?->nom ?? 'Compte' }}</span>
                                <span class="user-role">{{ $roleLabel }}</span>
                            </div>
                            <i class="fas fa-chevron-down caret-icon" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end chap-user-dropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                                    <i class="fas fa-user-edit me-2"></i> Modifier le profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.profile.password.edit') }}">
                                    <i class="fas fa-key me-2"></i> Mot de passe
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <div class="content">
                @yield('content')
            </div>
        </main>
    </div>

    <style>
        /* En-têtes admin : bleu marque (#2F1E6F) au lieu du noir (--ink) défini dans les vues */
        body.chap-admin-ui .page-header,
        body.chap-admin-ui .page-header-form,
        body.chap-admin-ui .page-header-detail {
            background: var(--bleu) !important;
            color: #fff !important;
        }
        body.chap-admin-ui .page-header h1,
        body.chap-admin-ui .page-header-form h1,
        body.chap-admin-ui .page-header-detail h1 {
            color: #fff !important;
        }
        body.chap-admin-ui .page-header p,
        body.chap-admin-ui .page-header-form p,
        body.chap-admin-ui .page-header-detail p {
            color: rgba(255, 255, 255, 0.92) !important;
        }
        body.chap-admin-ui .page-header-form .breadcrumb-custom,
        body.chap-admin-ui .page-header-form .breadcrumb-custom a,
        body.chap-admin-ui .page-header-detail .breadcrumb-custom a {
            color: rgba(255, 255, 255, 0.9) !important;
        }
        body.chap-admin-ui .page-header-form .breadcrumb-custom span {
            color: rgba(255, 255, 255, 0.75) !important;
        }
        body.chap-admin-ui .profile-page .profile-card-header,
        body.chap-admin-ui .card-header-modern {
            background: var(--bleu) !important;
        }
        body.chap-admin-ui .btn-modern-primary {
            background: var(--bleu) !important;
            border-color: transparent !important;
            color: #fff !important;
        }
        body.chap-admin-ui .btn-modern-primary:hover {
            background: var(--bleu-light) !important;
            color: #fff !important;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }

        if (window.innerWidth <= 768) {
            document.querySelectorAll('.nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    toggleSidebar();
                });
            });
        }

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('open');
                document.querySelector('.sidebar-overlay').classList.remove('active');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
