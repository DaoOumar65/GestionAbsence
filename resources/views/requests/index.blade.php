<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbsenceFlow - Mes Demandes</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --secondary: #f5f6fa;
            --text: #2d3436;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: var(--secondary);
            color: var(--text);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            font-size: 0.9em;
            color: #636e72;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 2em;
            font-weight: bold;
            color: var(--primary);
        }

        .filters {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #357abd;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.9em;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background: var(--secondary);
            font-weight: 600;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-approved {
            background: #d4edda;
            color: #155724;
        }

        .badge-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-conge {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-absence {
            background: #e2e3e5;
            color: #383d41;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><i class="fas fa-calendar-check" style="color: #667eea;"></i> Mes Demandes</h1>
                <p style="color: #636e72;">Gérez vos congés et absences avec <strong style="color: #667eea;">AbsenceFlow</strong></p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-home"></i> Tableau de bord
                </a>
                <a href="{{ route('requests.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Nouvelle Demande
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        <div class="stats">
            <div class="stat-card">
                <h3>Total</h3>
                <div class="number">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card">
                <h3>En attente</h3>
                <div class="number">{{ $stats['pending'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Approuvées</h3>
                <div class="number">{{ $stats['approved'] }}</div>
            </div>
            <div class="stat-card">
                <h3>Rejetées</h3>
                <div class="number">{{ $stats['rejected'] }}</div>
            </div>
        </div>

        <div class="filters">
            <a href="{{ route('requests.index') }}" class="btn {{ !$type ? 'btn-primary' : '' }}">Toutes</a>
            <a href="{{ route('requests.index', ['type' => 'conge']) }}" class="btn {{ $type == 'conge' ? 'btn-primary' : '' }}">Congés</a>
            <a href="{{ route('requests.index', ['type' => 'absence']) }}" class="btn {{ $type == 'absence' ? 'btn-primary' : '' }}">Absences</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Catégorie</th>
                    <th>Période</th>
                    <th>Jours</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                <tr>
                    <td>
                        <span class="badge badge-{{ $request->type }}">
                            {{ ucfirst($request->type) }}
                        </span>
                    </td>
                    <td>{{ $request->category }}</td>
                    <td>
                        {{ $request->start_date->format('d/m/Y') }} - {{ $request->end_date->format('d/m/Y') }}
                    </td>
                    <td>{{ $request->days_count }} jour(s)</td>
                    <td>
                        <span class="badge badge-{{ $request->status }}">
                            @if($request->status == 'pending') En attente
                            @elseif($request->status == 'approved') Approuvée
                            @else Rejetée
                            @endif
                        </span>
                    </td>
                    <td class="actions">
                        <a href="{{ route('requests.show', $request->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($request->status == 'pending')
                        <a href="{{ route('requests.edit', $request->id) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('requests.destroy', $request->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirmer la suppression ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding: 40px;">
                        <i class="fas fa-inbox" style="font-size: 3em; color: #dfe6e9;"></i>
                        <p style="margin-top: 10px; color: #636e72;">Aucune demande trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
