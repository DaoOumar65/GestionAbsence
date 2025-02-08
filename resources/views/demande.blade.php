<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plannifier</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 20px 30px;
            width: 100%;
            max-width: 500px;
        }
        h2 {
            text-align: center;
            color: #4CAF50;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }
        input, select, textarea, button {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            width: 100%;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        .reset-btn {
            background: #f44336;
        }
        .reset-btn:hover {
            background: #e53935;
        }
        .demandes-list {
            margin-top: 20px;
        }
        .demandes-list ul {
            list-style: none;
            padding: 0;
        }
        .demandes-list li {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        @if(session('success'))
            <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif

        <h2>Demande de Congé</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="name">Nom complet</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div>
                <label for="leave-type">Type de congé</label>
                <select id="leave-type" name="leave_type" required>
                    <option value="">-- Sélectionnez un type --</option>
                    <option value="congé annuel">Congé annuel</option>
                    <option value="congé maladie">Congé maladie</option>
                    <option value="congé sans solde">Congé sans solde</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            <div>
                <label for="start-date">Date de début</label>
                <input type="date" id="start-date" name="start_date" required>
            </div>
            <div>
                <label for="end-date">Date de fin</label>
                <input type="date" id="end-date" name="end_date" required>
            </div>
            <div>
                <label for="reason">Raison (facultatif)</label>
                <textarea id="reason" name="reason" rows="3"></textarea>
            </div>
            <div>
                <label for="justificatif">Ajouter un justificatif (facultatif)</label>
                <input type="file" id="justificatif" name="justificatif" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit">Soumettre</button>
                <button type="reset" class="reset-btn">Réinitialiser</button>
            </div>
        </form>
    </div>

</body>
</html>
