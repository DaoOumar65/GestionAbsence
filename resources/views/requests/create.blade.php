@extends('layouts.app')

@section('content')
<style>
    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .form-header {
        background: #667eea;
        color: white;
        padding: 24px 32px;
        border-bottom: 3px solid #5568d3;
    }

    .form-header h1 {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-body {
        padding: 32px;
    }

    .type-selector {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 32px;
    }

    .type-card {
        position: relative;
        padding: 24px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .type-card:hover {
        border-color: #667eea;
        background: #f9fafb;
    }

    .type-card.active {
        border-color: #667eea;
        background: #ede9fe;
    }

    .type-card input {
        position: absolute;
        opacity: 0;
    }

    .type-icon {
        font-size: 36px;
        margin-bottom: 12px;
        color: #667eea;
    }

    .type-label {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-group label .required {
        color: #e74c3c;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
        font-family: inherit;
    }

    .error-message {
        color: #e74c3c;
        font-size: 13px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        padding-top: 24px;
        border-top: 1px solid #e5e7eb;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: #667eea;
        color: white;
    }

    .btn-primary:hover {
        background: #5568d3;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-secondary:hover {
        background: #4b5563;
    }

    .file-input-wrapper {
        position: relative;
    }

    .file-input-wrapper input[type="file"] {
        padding: 8px 12px;
    }

    .help-text {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }
</style>

<div class="form-card">
    <div class="form-header">
        <h1>
            <i class="fas fa-file-alt"></i>
            Nouvelle Demande
        </h1>
    </div>

    <div class="form-body">

        <form action="{{ route('requests.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="type-selector">
                <label class="type-card {{ $type == 'conge' ? 'active' : '' }}">
                    <input type="radio" name="type" value="conge" {{ $type == 'conge' ? 'checked' : '' }} required>
                    <div class="type-icon">
                        <i class="fas fa-umbrella-beach"></i>
                    </div>
                    <div class="type-label">Congé</div>
                </label>
                <label class="type-card {{ $type == 'absence' ? 'active' : '' }}">
                    <input type="radio" name="type" value="absence" {{ $type == 'absence' ? 'checked' : '' }} required>
                    <div class="type-icon">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="type-label">Absence</div>
                </label>
            </div>

            <div class="form-group">
                <label for="category">Catégorie <span class="required">*</span></label>
                <select name="category" id="category" class="form-control" required>
                    <option value="">Sélectionner une catégorie</option>
                    <optgroup label="Congés">
                        <option value="Congé Annuel">Congé Annuel</option>
                        <option value="Congé Maladie">Congé Maladie</option>
                        <option value="Congé Exceptionnel">Congé Exceptionnel</option>
                        <option value="Congé Maternité">Congé Maternité</option>
                        <option value="Congé Paternité">Congé Paternité</option>
                    </optgroup>
                    <optgroup label="Absences">
                        <option value="Absence Maladie">Absence Maladie</option>
                        <option value="Absence Urgence">Absence Urgence</option>
                        <option value="Absence Personnelle">Absence Personnelle</option>
                        <option value="Retard">Retard</option>
                    </optgroup>
                </select>
                @error('category')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Date de début <span class="required">*</span></label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" required>
                    @error('start_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">Date de fin <span class="required">*</span></label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required>
                    @error('end_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_time">Heure de début</label>
                    <input type="time" name="start_time" id="start_time" class="form-control" value="{{ old('start_time') }}">
                </div>

                <div class="form-group">
                    <label for="end_time">Heure de fin</label>
                    <input type="time" name="end_time" id="end_time" class="form-control" value="{{ old('end_time') }}">
                </div>
            </div>

            <div class="form-group">
                <label for="reason">Motif</label>
                <textarea name="reason" id="reason" class="form-control" placeholder="Décrivez la raison de votre demande...">{{ old('reason') }}</textarea>
                @error('reason')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="attachment">Justificatif</label>
                <div class="file-input-wrapper">
                    <input type="file" name="attachment" id="attachment" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <div class="help-text">Formats acceptés: PDF, JPG, PNG (Max 2MB)</div>
                </div>
                @error('attachment')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i>
                    Soumettre la demande
                </button>
                <a href="{{ route('requests.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.type-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.type-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
@endsection
