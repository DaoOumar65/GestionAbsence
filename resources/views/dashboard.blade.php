<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbsenceFlow - Tableau de Bord</title>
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

        .container {
            padding: 20px;
            min-height: 100vh;
        }

        .dashboard {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 25px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header avec Logo */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
            margin-bottom: 25px;
        }

        .logo-section {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-text .brand-name {
            font-size: 1.8em;
            font-weight: 700;
            color: var(--primary-color);
        }

        .logo-text .tagline {
            font-size: 0.75em;
            color: #636e72;
            font-weight: 400;
        }

        .solde {
            background: var(--accent-color);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9em;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }

        .user-section {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 15px;
            background: var(--secondary-color);
            border-radius: 25px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .user-section span {
            cursor: pointer;
            font-size: 1.2em;
            transition: color 0.3s ease;
        }

        .user-section span:hover {
            color: var(--primary-color);
        }

        /* Sidebar */
        .sidebar-title {
            font-size: 1.1em;
            font-weight: 600;
            color: white;
            padding: 15px 20px;
            margin-bottom: 0;
            background: rgba(255,255,255,0.15);
            border-radius: 10px 10px 0 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9em;
        }

        .sidebar-menu {
            background: white;
            border-radius: 0 0 10px 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .menu-item {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            border-bottom: 1px solid var(--secondary-color);
        }

        .menu-item:last-child {
            border-bottom: none;
        }

        .menu-item a {
            text-decoration: none;
            color: inherit;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
        }

        .menu-item:hover {
            background: var(--primary-color);
            color: white;
            border-left: 4px solid var(--accent-color);
        }

        .menu-item.active {
            background: var(--primary-color);
            color: white;
            border-left: 4px solid var(--accent-color);
        }

        .menu-item i {
            color: #667eea;
            font-size: 1.1em;
            transition: all 0.3s ease;
            width: 20px;
        }

        .menu-item:hover i {
            color: white;
            transform: translateX(5px);
        }

        /* Main Content */
        .main-content {
            display: flex;
            gap: 30px;
        }

        .content {
            flex: 1;
        }

        /* Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-color);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
        }

        .card div:first-child {
            color: #636e72;
            font-size: 0.9em;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .card div:last-child {
            font-size: 2.5em;
            font-weight: 700;
            color: var(--primary-color);
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .table-header {
            padding: 20px;
            background: var(--primary-color);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header div:first-child {
            font-size: 1.2em;
            font-weight: 600;
        }

        .filter-select {
            padding: 8px 15px;
            border-radius: 8px;
            border: 2px solid rgba(255,255,255,0.3);
            outline: none;
            cursor: pointer;
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 500;
        }

        .filter-select option {
            color: var(--text-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: var(--secondary-color);
            font-weight: 600;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        tr:hover {
            background: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 15px;
        }

        .actions a {
            color: inherit;
            text-decoration: none;
        }

        .actions span {
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
            color: #667eea;
        }

        .actions span:hover {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }

        /* Profile Section */
        .profile-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--border-color);
        }

        .logout {
            margin-top: 15px;
            color: #e74c3c;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 10px;
        }

        .logout:hover {
            color: white;
            background: var(--danger-color);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-content {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                gap: 15px;
            }

            .logo-section {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <header class="header">
                <div class="logo-section">
                    <div class="logo-container">
                        <div class="logo-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="logo-text">
                            <div class="brand-name">AbsenceFlow</div>
                            <div class="tagline">Gestion intelligente des absences</div>
                        </div>
                    </div>
                    <div class="solde">
                        <i class="fas fa-clock"></i> Solde: 25 jours restants
                    </div>
                </div>
                <div class="user-section">
                    <span><i class="fas fa-bell"></i></span>
                    <div class="user-info">
                        <div class="user-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </header>

            <div class="main-content">
                <aside class="sidebar">
                    <div class="sidebar-title">
                        <i class="fas fa-bars"></i> Navigation
                    </div>
                    <div class="sidebar-menu">
                        <div class="menu-item">
                           <a href="{{ route('dashboard') }}">
                           <i class="fas fa-home"></i> 
                           Tableau de Bord
                           </a> 
                        </div>
                        <div class="menu-item">
                        <a href="{{ route('requests.create') }}">
                           <i class="fas fa-plus-circle"></i>
                           Nouvelle Demande
                           </a> 
                        </div>
                        <div class="menu-item">
                        <a href="{{ route('requests.index') }}">
                           <i class="fas fa-list-alt"></i>
                           Mes Demandes
                           </a> 
                        </div>
                        <div class="menu-item">
                        <a href="{{ route('requests.index', ['type' => 'conge']) }}">
                           <i class="fas fa-umbrella-beach"></i>
                           Congés
                           </a> 
                        </div>
                        <div class="menu-item">
                        <a href="{{ route('requests.index', ['type' => 'absence']) }}">
                           <i class="fas fa-user-clock"></i>
                           Absences
                           </a> 
                        </div>
                        <div class="profile-section">
                            <div class="menu-item">
                                <a href="#">
                                <i class="fas fa-user-circle"></i>
                                Mon Profil
                                </a>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="logout" style="border: none; background: none; width: 100%; text-align: left;">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <main class="content">
                    <div class="stats-cards">
                        <div class="card">
                            <div>Congés en cours</div>
                            <div>{{ $stats['conges_pending'] ?? 0 }}</div>
                        </div>
                        <div class="card">
                            <div>Absences en cours</div>
                            <div>{{ $stats['absences_pending'] ?? 0 }}</div>
                        </div>
                        <div class="card">
                            <div>Total demandes</div>
                            <div>{{ $stats['total_requests'] ?? 0 }}</div>
                        </div>
                    </div>

                    <div class="table-container">
                        <div class="table-header">
                            <div><i class="fas fa-history"></i> Dernières Demandes</div>
                            <select class="filter-select" onchange="window.location.href='{{ route('requests.index') }}?type=' + this.value">
                                <option value="">Tous les types</option>
                                <option value="conge">Congés</option>
                                <option value="absence">Absences</option>
                            </select>
                        </div>
                        
                        <table>
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Date de demande</th>
                                    <th>État</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentRequests ?? [] as $request)
                                <tr>
                                    <td>{{ ucfirst($request->type) }} - {{ $request->category }}</td>
                                    <td>{{ $request->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @if($request->status == 'pending') En cours
                                        @elseif($request->status == 'approved') Approuvée
                                        @else Rejetée
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('requests.show', $request->id) }}">
                                                <span><i class="fas fa-eye"></i></span>
                                            </a>
                                            @if($request->status == 'pending')
                                            <a href="{{ route('requests.edit', $request->id) }}">
                                                <span><i class="fas fa-edit"></i></span>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" style="text-align:center;">Aucune demande récente</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </main>
            </div>
        </div>
    </div>

    
</body>
</html>