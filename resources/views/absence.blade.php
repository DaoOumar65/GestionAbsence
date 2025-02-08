<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes d'Absence</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
       /* Variables globales pour le mode clair (par défaut) */
:root {
    --primary-color: #4a90e2;
    --secondary-color: #f5f6fa;
    --accent-color: #2ecc71;
    --danger-color: #e74c3c;
    --text-color: #2d3436;
    --border-color: #dfe6e9;
    --hover-color: #74b9ff;
    --gradient: linear-gradient(135deg, #4a90e2, #74b9ff);
}

/* Variables pour le mode sombre */
body.dark-mode {
    --primary-color: #74b9ff;
    --secondary-color: #2d3436;
    --accent-color: #00cec9;
    --danger-color: #e17055;
    --text-color: #f5f6fa;
    --border-color: #636e72;
    --hover-color: #0984e3;
    --gradient: linear-gradient(135deg, #2d3436, #636e72);
}

/* Application des couleurs */
body {
    background: var(--secondary-color);
    color: var(--text-color);
    font-family: 'Segoe UI', Tahoma, sans-serif;
    margin: 0;
    padding: 0;
}

.sidebar {
    background: var(--gradient);
    color: var(--text-color);
}

.sidebar-menu .menu-item:hover {
    background: var(--secondary-color);
    color: var(--primary-color);
}

.logout {
    background: var(--danger-color);
}

.logout:hover {
    background: #ff6f61;
}

.main-content {
    background: var(--secondary-color);
    color: var(--text-color);
}

.table-container table th {
    background: var(--secondary-color);
    color: var(--text-color);
}

.table-container table tr:hover {
    background: var(--hover-color);
}

.actions span {
    color: var(--primary-color);
}

.actions span:hover {
    color: var(--accent-color);
}

/* Styles pour l'icône de bascule */
.toggle-theme {
    font-size: 1.2em;
    cursor: pointer;
    color: var(--primary-color);
    margin-left: 15px;
    transition: color 0.3s ease;
}

.toggle-theme:hover {
    color: var(--accent-color);
}


        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: var(--secondary-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 20px;
            max-width: 1400px;
            margin: auto;
        }

        .dashboard {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
        }

        /* Sidebar */
        .sidebar {
            background: var(--gradient);
            border-radius: 15px;
            padding: 20px;
            color: white;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        }

        .sidebar-title a {
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
            text-decoration:none;
        }

        .sidebar-menu .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1em;
        }

        .menu-item i {
            font-size: 1.2em;
        }

        .menu-item:hover {
            background: white;
            color: var(--primary-color);
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .logout {
            margin-top: 30px;
            padding: 15px;
            background: var(--danger-color);
            color: white;
            text-align: center;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout:hover {
            background: #ff6f61;
        }

        /* Main Content */
        .main-content {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 1.8em;
            font-weight: bold;
        }

        .action-button {
            background: var(--gradient);
            color: white;
            padding: 12px 20px;
            margin-left: 390px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .action-button:hover {
            background: var(--hover-color);
            transform: translateY(-2px);
        }

        /* Table */
        .table-container {
            margin-top: 20px;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        table th {
            background: var(--secondary-color);
            font-weight: bold;
            text-transform: uppercase;
        }

        table tr:hover {
            background: #f8f9fa;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        table td {
            color: var(--text-color);
        }

        .actions span {
            color: var(--primary-color);
            cursor: pointer;
            font-weight: bold;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .actions span:hover {
            color: var(--accent-color);
            transform: scale(1.1);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container" >
        <div class="dashboard">
            <!-- Sidebar -->
            <aside class="sidebar">
                <div class="sidebar-title"><a href="/">Tableau de Bord</a></div>
                <div class="sidebar-menu">
                    <div class="menu-item">
                        <i class="fas fa-calendar"></i>
                        <a href="#" style="color: inherit; text-decoration: none;">Demandes d'Absence</a>
                    </div>
                    <div class="menu-item">
                        <i class="fas fa-user"></i>
                        <a href="#" style="color: inherit; text-decoration: none;">Mon Profil</a>
                    </div>
                </div>
                <div class="logout">Déconnexion</div>
            </aside>

            <!-- Main Content -->
            <div class="main-content">
                <header class="header-content">
                    <h1 class="title">Demandes d'Absence</h1>
                    
                    <button class="action-button">
                        <i class="fas fa-plus"></i> Faire une Demande
                    </button>
                    <i class="fas fa-adjust toggle-theme" onclick="toggleTheme()"></i>

                </header>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Date</th>
                                <th>État</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Absence Maladie</td>
                                <td>01/02/2025</td>
                                <td>Approuvée</td>
                                <td class="actions">
                                    <span>Modifier</span> | <span>Annuler</span>
                                </td>
                            </tr>
                            <tr>
                                <td>Absence Personnelle</td>
                                <td>15/01/2025</td>
                                <td>En Attente</td>
                                <td class="actions">
                                    <span>Modifier</span> | <span>Annuler</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleTheme() {
    document.body.classList.toggle('dark-mode');
}
    </script>
</body>
</html>
