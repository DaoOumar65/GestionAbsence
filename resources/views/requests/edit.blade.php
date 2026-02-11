<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbsenceFlow - Modifier la Demande</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f5f6fa;
            color: #2d3436;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            margin-bottom: 30px;
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #dfe6e9;
            border-radius: 5px;
            font-size: 1em;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            padding: 12px 30px;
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

        .btn-secondary {
            background: #636e72;
            color: white;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .error {
            color: #e74c3c;
            font-size: 0.9em;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1><i class="fas fa-edit"></i> Modifier la Demande</h1>

            <form action="{{ route('requests.update', $requestModel->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="category">Catégorie *</label>
                    <select name="category" id="category" required>
                        <option value="">Sélectionner...</option>
                        <optgroup label="Congés">
                            <option value="Congé Annuel" {{ $requestModel->category == 'Congé Annuel' ? 'selected' : '' }}>Congé Annuel</option>
                            <option value="Congé Maladie" {{ $requestModel->category == 'Congé Maladie' ? 'selected' : '' }}>Congé Maladie</option>
                            <option value="Congé Exceptionnel" {{ $requestModel->category == 'Congé Exceptionnel' ? 'selected' : '' }}>Congé Exceptionnel</option>
                            <option value="Congé Maternité" {{ $requestModel->category == 'Congé Maternité' ? 'selected' : '' }}>Congé Maternité</option>
                            <option value="Congé Paternité" {{ $requestModel->category == 'Congé Paternité' ? 'selected' : '' }}>Congé Paternité</option>
                        </optgroup>
                        <optgroup label="Absences">
                            <option value="Absence Maladie" {{ $requestModel->category == 'Absence Maladie' ? 'selected' : '' }}>Absence Maladie</option>
                            <option value="Absence Urgence" {{ $requestModel->category == 'Absence Urgence' ? 'selected' : '' }}>Absence Urgence</option>
                            <option value="Absence Personnelle" {{ $requestModel->category == 'Absence Personnelle' ? 'selected' : '' }}>Absence Personnelle</option>
                            <option value="Retard" {{ $requestModel->category == 'Retard' ? 'selected' : '' }}>Retard</option>
                        </optgroup>
                    </select>
                    @error('category')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="start_date">Date de début *</label>
                    <input type="date" name="start_date" id="start_date" value="{{ $requestModel->start_date->format('Y-m-d') }}" required>
                    @error('start_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">Date de fin *</label>
                    <input type="date" name="end_date" id="end_date" value="{{ $requestModel->end_date->format('Y-m-d') }}" required>
                    @error('end_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="start_time">Heure de début (optionnel)</label>
                    <input type="time" name="start_time" id="start_time" value="{{ $requestModel->start_time }}">
                </div>

                <div class="form-group">
                    <label for="end_time">Heure de fin (optionnel)</label>
                    <input type="time" name="end_time" id="end_time" value="{{ $requestModel->end_time }}">
                </div>

                <div class="form-group">
                    <label for="reason">Motif</label>
                    <textarea name="reason" id="reason">{{ $requestModel->reason }}</textarea>
                    @error('reason')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="attachment">Justificatif (PDF, JPG, PNG - Max 2MB)</label>
                    @if($requestModel->attachment)
                        <p style="margin-bottom: 10px; color: #636e72;">
                            <i class="fas fa-file"></i> Fichier actuel : 
                            <a href="{{ Storage::url($requestModel->attachment) }}" target="_blank">Voir</a>
                        </p>
                    @endif
                    <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png">
                    @error('attachment')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Enregistrer
                    </button>
                    <a href="{{ route('requests.show', $requestModel->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
