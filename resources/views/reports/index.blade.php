@extends('layouts.app')

@section('content')
<style>
    .report-header {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .report-title {
        font-size: 24px;
        font-weight: 600;
        color: #1f2937;
    }

    .period-selector {
        display: flex;
        gap: 8px;
    }

    .period-btn {
        padding: 8px 16px;
        border: 1px solid #d1d5db;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        color: #374151;
    }

    .period-btn.active {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 14px;
        color: #6b7280;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }

    .chart-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .chart-title {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 20px;
    }

    .chart-bar {
        margin-bottom: 16px;
    }

    .chart-bar-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
        font-size: 14px;
        color: #374151;
    }

    .chart-bar-track {
        height: 32px;
        background: #f3f4f6;
        border-radius: 6px;
        overflow: hidden;
    }

    .chart-bar-fill {
        height: 100%;
        background: #667eea;
        display: flex;
        align-items: center;
        padding: 0 12px;
        color: white;
        font-size: 13px;
        font-weight: 600;
        transition: width 0.3s;
    }

    .table-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .table-title {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 16px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 12px;
        background: #f9fafb;
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 14px;
        color: #374151;
    }

    tr:hover {
        background: #f9fafb;
    }

    .rank-badge {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 12px;
    }

    .rank-1 { background: #fbbf24; color: white; }
    .rank-2 { background: #d1d5db; color: white; }
    .rank-3 { background: #f59e0b; color: white; }
    .rank-other { background: #e5e7eb; color: #6b7280; }
</style>

<div class="report-header">
    <h1 class="report-title">
        <i class="fas fa-chart-bar"></i>
        Rapports et Statistiques
    </h1>
    <div class="period-selector">
        <a href="{{ route('reports.index', ['period' => 'week']) }}" class="period-btn {{ $period == 'week' ? 'active' : '' }}">Semaine</a>
        <a href="{{ route('reports.index', ['period' => 'month']) }}" class="period-btn {{ $period == 'month' ? 'active' : '' }}">Mois</a>
        <a href="{{ route('reports.index', ['period' => 'quarter']) }}" class="period-btn {{ $period == 'quarter' ? 'active' : '' }}">Trimestre</a>
        <a href="{{ route('reports.index', ['period' => 'year']) }}" class="period-btn {{ $period == 'year' ? 'active' : '' }}">Année</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-value">{{ $stats['total_requests'] }}</div>
        <div class="stat-label">Total Demandes</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #10b981;">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-value">{{ $stats['approved'] }}</div>
        <div class="stat-label">Approuvées</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #f59e0b;">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-label">En Attente</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fee2e2; color: #ef4444;">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-value">{{ $stats['rejected'] }}</div>
        <div class="stat-label">Rejetées</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #ede9fe; color: #667eea;">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div class="stat-value">{{ $stats['total_days'] }}</div>
        <div class="stat-label">Jours d'Absence</div>
    </div>
</div>

<div class="charts-grid">
    <div class="chart-card">
        <h2 class="chart-title">Par Type</h2>
        @foreach($byType as $item)
            @php
                $max = $byType->max('count');
                $percentage = $max > 0 ? ($item->count / $max) * 100 : 0;
            @endphp
            <div class="chart-bar">
                <div class="chart-bar-label">
                    <span>{{ ucfirst($item->type) }}</span>
                    <span>{{ $item->count }}</span>
                </div>
                <div class="chart-bar-track">
                    <div class="chart-bar-fill" style="width: {{ $percentage }}%;">
                        {{ $item->count }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="chart-card">
        <h2 class="chart-title">Par Catégorie</h2>
        @foreach($byCategory->take(5) as $item)
            @php
                $max = $byCategory->max('count');
                $percentage = $max > 0 ? ($item->count / $max) * 100 : 0;
            @endphp
            <div class="chart-bar">
                <div class="chart-bar-label">
                    <span>{{ $item->category }}</span>
                    <span>{{ $item->count }}</span>
                </div>
                <div class="chart-bar-track">
                    <div class="chart-bar-fill" style="width: {{ $percentage }}%;">
                        {{ $item->count }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="table-card">
    <h2 class="table-title">Top 10 - Personnel avec le Plus d'Absences</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 60px;">Rang</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th style="text-align: right;">Nombre d'Absences</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topAbsentees as $index => $user)
                <tr>
                    <td>
                        <span class="rank-badge rank-{{ $index < 3 ? $index + 1 : 'other' }}">
                            {{ $index + 1 }}
                        </span>
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td style="text-align: right; font-weight: 600;">{{ $user->requests_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #9ca3af;">Aucune donnée disponible</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
