<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AbsenceFlow')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #f5f6fa;
            --accent-color: #2ecc71;
            --danger-color: #e74c3c;
            --text-color: #2d3436;
            --border-color: #dfe6e9;
            --hover-color: #5568d3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: var(--secondary-color);
            color: var(--text-color);
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--primary-color);
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 20px 0;
            border-bottom: 2px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .logo-text .brand-name {
            font-size: 1.5em;
            font-weight: 700;
        }

        .logo-text .tagline {
            font-size: 0.7em;
            opacity: 0.8;
        }

        .sidebar-menu {
            margin-top: 20px;
        }

        .menu-section {
            margin-bottom: 25px;
        }

        .menu-section-title {
            color: rgba(255,255,255,0.6);
            font-size: 0.75em;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 15px;
            font-weight: 600;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .menu-item a:hover,
        .menu-item a.active {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        .menu-item i {
            width: 20px;
            text-align: center;
        }

        .logout-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid rgba(255,255,255,0.2);
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            background: rgba(231, 76, 60, 0.2);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1em;
        }

        .logout-btn:hover {
            background: var(--danger-color);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .app-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }
        }

        @yield('styles')
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <div class="logo-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="logo-text">
                        <div class="brand-name">AbsenceFlow</div>
                        <div class="tagline">Gestion des absences</div>
                    </div>
                </div>
            </div>

            <nav class="sidebar-menu">
                <div class="menu-section">
                    <div class="menu-section-title">Principal</div>
                    <div class="menu-item">
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-home"></i>
                            <span>Tableau de Bord</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('requests.create') }}" class="{{ request()->routeIs('requests.create') ? 'active' : '' }}">
                            <i class="fas fa-plus-circle"></i>
                            <span>Nouvelle Demande</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('requests.index') }}" class="{{ request()->routeIs('requests.index') && !request('type') ? 'active' : '' }}">
                            <i class="fas fa-list-alt"></i>
                            <span>Toutes les Demandes</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('calendar.index') }}" class="{{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Calendrier</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.index') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i>
                            <span>Rapports</span>
                        </a>
                    </div>
                </div>

                <div class="menu-section">
                    <div class="menu-section-title">Filtres</div>
                    <div class="menu-item">
                        <a href="{{ route('requests.index', ['type' => 'conge']) }}" class="{{ request('type') == 'conge' ? 'active' : '' }}">
                            <i class="fas fa-umbrella-beach"></i>
                            <span>Congés</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="{{ route('requests.index', ['type' => 'absence']) }}" class="{{ request('type') == 'absence' ? 'active' : '' }}">
                            <i class="fas fa-user-clock"></i>
                            <span>Absences</span>
                        </a>
                    </div>
                </div>

                <div class="menu-section">
                    <div class="menu-section-title">Compte</div>
                    <div class="menu-item">
                        <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.index') ? 'active' : '' }}">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a href="#">
                            <i class="fas fa-user-circle"></i>
                            <span>Mon Profil</span>
                        </a>
                    </div>
                </div>

                <div class="logout-section">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>
</body>
</html>
