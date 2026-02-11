<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbsenceFlow - Détails de la Demande</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #f5f6fa;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --text: #2d3436;
            --border: #dfe6e9;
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
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .back-link:hover {
            gap: 12px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header {
            background: var(--primary);
            color: white;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h1 {
            font-size: 1.8em;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-badge {
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9em;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .card-body {
            padding: 30px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.2em;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary);
        }

        .info-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .info-table tr {
            background: var(--secondary);
        }

        .info-table td {
            padding: 15px 20px;
        }

        .info-table td:first-child {
            font-weight: 600;
            color: #636e72;
            width: 200px;
            border-radius: 8px 0 0 8px;
        }

        .info-table td:last-child {
            color: var(--text);
            border-radius: 0 8px 8px 0;
        }

        .type-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: 600;
        }

        .type-conge {
            background: #e3f2fd;
            color: #1976d2;
        }

        .type-absence {
            background: #fce4ec;
            color: #c2185b;
        }

        .days-badge {
            background: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .reason-box {
            background: var(--secondary);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--primary);
            line-height: 1.6;
        }

        .attachment-card {
            background: var(--secondary);
            padding: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .attachment-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .attachment-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
        }

        .download-btn {
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .download-btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }

        .decision-box {
            background: var(--secondary);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--success);
        }

        .decision-box.rejected {
            border-left-color: var(--danger);
        }

        .decision-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .decision-avatar {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.2em;
        }

        .decision-details h4 {
            color: var(--text);
            margin-bottom: 5px;
        }

        .decision-details p {
            color: #636e72;
            font-size: 0.9em;
        }

        .rejection-reason {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 3px solid var(--danger);
        }

        .actions {
            display: flex;
            gap: 10px;
            padding: 20px 30px;
            background: var(--secondary);
            border-top: 1px solid var(--border);
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            font-size: 0.95em;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-secondary {
            background: #636e72;
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        @media (max-width: 768px) {
            .card-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .info-table td:first-child {
                width: 120px;
                font-size: 0.9em;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('requests.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>

        <div class="card">
            <div class="card-header">
                <h1>
                    <i class="fas fa-file-alt"></i>
                    Demande #{{ $requestModel->id }}
                </h1>
                <span class="status-badge status-{{ $requestModel->status }}">
                    @if($requestModel->status == 'pending')
                        <i class="fas fa-clock"></i> En attente
                    @elseif($requestModel->status == 'approved')
                        <i class="fas fa-check-circle"></i> Approuvée
                    @else
                        <i class="fas fa-times-circle"></i> Rejetée
                    @endif
                </span>
            </div>

            <div class="card-body">
                <!-- Informations Générales -->
                <div class="section">
                    <h3 class="section-title">
                        <i class="fas fa-info-circle"></i>
                        Informations Générales
                    </h3>
                    <table class="info-table">
                        <tr>
                            <td>Type de demande</td>
                            <td>
                                <span class="type-badge type-{{ $requestModel->type }}">
                                    @if($requestModel->type == 'conge')
                                        <i class="fas fa-umbrella-beach"></i>
                                    @else
                                        <i class="fas fa-user-clock"></i>
                                    @endif
                                    {{ ucfirst($requestModel->type) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>Catégorie</td>
                            <td><strong>{{ $requestModel->category }}</strong></td>
                        </tr>
                        <tr>
                            <td>Durée</td>
                            <td>
                                <span class="days-badge">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ $requestModel->days_count }} jour(s)
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>Date de création</td>
                            <td>
                                <i class="fas fa-calendar-plus" style="color: var(--primary);"></i>
                                {{ $requestModel->created_at->format('d/m/Y à H:i') }}
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Période -->
                <div class="section">
                    <h3 class="section-title">
                        <i class="fas fa-calendar-week"></i>
                        Période Demandée
                    </h3>
                    <table class="info-table">
                        <tr>
                            <td>Date de début</td>
                            <td>
                                <i class="fas fa-calendar-day" style="color: var(--primary);"></i>
                                {{ $requestModel->start_date->format('d/m/Y') }}
                                @if($requestModel->start_time)
                                    à {{ $requestModel->start_time }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Date de fin</td>
                            <td>
                                <i class="fas fa-calendar-check" style="color: var(--primary);"></i>
                                {{ $requestModel->end_date->format('d/m/Y') }}
                                @if($requestModel->end_time)
                                    à {{ $requestModel->end_time }}
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Motif -->
                @if($requestModel->reason)
                <div class="section">
                    <h3 class="section-title">
                        <i class="fas fa-comment-dots"></i>
                        Motif de la Demande
                    </h3>
                    <div class="reason-box">
                        {{ $requestModel->reason }}
                    </div>
                </div>
                @endif

                <!-- Justificatif -->
                @if($requestModel->attachment)
                <div class="section">
                    <h3 class="section-title">
                        <i class="fas fa-paperclip"></i>
                        Justificatif
                    </h3>
                    <div class="attachment-card">
                        <div class="attachment-info">
                            <div class="attachment-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <strong>Document justificatif</strong>
                                <p style="color: #636e72; font-size: 0.9em; margin-top: 5px;">Fichier joint à la demande</p>
                            </div>
                        </div>
                        <a href="{{ Storage::url($requestModel->attachment) }}" target="_blank" class="download-btn">
                            <i class="fas fa-download"></i>
                            Télécharger
                        </a>
                    </div>
                </div>
                @endif

                <!-- Décision -->
                @if($requestModel->status == 'approved' && $requestModel->approver)
                <div class="section">
                    <h3 class="section-title">
                        <i class="fas fa-check-circle"></i>
                        Approbation
                    </h3>
                    <div class="decision-box">
                        <div class="decision-info">
                            <div class="decision-avatar">
                                {{ substr($requestModel->approver->name, 0, 1) }}
                            </div>
                            <div class="decision-details">
                                <h4>Approuvée par {{ $requestModel->approver->name }}</h4>
                                <p>
                                    <i class="fas fa-clock"></i>
                                    {{ $requestModel->decision_date->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($requestModel->status == 'rejected')
                <div class="section">
                    <h3 class="section-title">
                        <i class="fas fa-times-circle"></i>
                        Rejet
                    </h3>
                    <div class="decision-box rejected">
                        @if($requestModel->approver)
                        <div class="decision-info">
                            <div class="decision-avatar" style="background: var(--danger);">
                                {{ substr($requestModel->approver->name, 0, 1) }}
                            </div>
                            <div class="decision-details">
                                <h4>Rejetée par {{ $requestModel->approver->name }}</h4>
                                <p>
                                    <i class="fas fa-clock"></i>
                                    {{ $requestModel->decision_date->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                        </div>
                        @endif
                        @if($requestModel->rejection_reason)
                        <div class="rejection-reason">
                            <strong style="color: var(--danger);">Raison du rejet :</strong>
                            <p style="margin-top: 10px;">{{ $requestModel->rejection_reason }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <div class="actions">
                <a href="{{ route('requests.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                
                @if($requestModel->status == 'pending')
                <a href="{{ route('requests.edit', $requestModel->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                
                <form action="{{ route('requests.destroy', $requestModel->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
