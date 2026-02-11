# 🌊 AbsenceFlow - Système de Gestion des Absences et Congés

<div align="center">
  <img src="public/logo.svg" alt="AbsenceFlow Logo" width="120"/>
  <h3>Gestion intelligente des absences</h3>
  <p>Simplifiez la gestion de vos congés et absences avec AbsenceFlow</p>
</div>

---

## 📋 Description
AbsenceFlow est une application web Laravel moderne pour gérer les demandes de congés et d'absences des employés avec un système d'approbation intégré.

## 🚀 Technologies
- Laravel 10.10
- PHP 8.1+
- MySQL
- Laravel Jetstream (Authentification)
- Livewire 3.0
- Tailwind CSS

## 📦 Installation

### Prérequis
- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM

### Étapes d'installation

1. **Cloner le projet**
```bash
cd ACCO
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Installer les dépendances JavaScript**
```bash
npm install
```

4. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurer la base de données**
Éditer le fichier `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionconge
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

6. **Créer la base de données**
```sql
CREATE DATABASE gestionconge;
```

7. **Exécuter les migrations**
```bash
php artisan migrate
```

8. **Créer le lien symbolique pour le storage**
```bash
php artisan storage:link
```

9. **Générer des utilisateurs de test (optionnel)**
```bash
php artisan db:seed --class=UserSeeder
```

10. **Compiler les assets**
```bash
npm run dev
```

11. **Lancer le serveur**
```bash
php artisan serve
```

Accéder à l'application : http://localhost:8000

## 👥 Utilisateurs de test

Après avoir exécuté le seeder :

- **Admin**: admin@example.com / password
- **Manager**: manager@example.com / password
- **Employé**: employee@example.com / password

## 🎯 Fonctionnalités

### Pour les employés
- ✅ Créer des demandes de congés
- ✅ Créer des demandes d'absences
- ✅ Consulter l'historique des demandes
- ✅ Modifier/Annuler les demandes en attente
- ✅ Joindre des justificatifs
- ✅ Tableau de bord avec statistiques

### Pour les managers
- ✅ Approuver/Rejeter les demandes
- ✅ Consulter toutes les demandes
- ✅ Ajouter des commentaires de rejet

## 📁 Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── DemandeController.php
│   │   ├── LeaveRequestController.php
│   │   └── AbsenceController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Demandes.php
│   ├── LeaveRequest.php
│   └── AbsenceRequest.php
├── Policies/
│   ├── DemandesPolicy.php
│   └── LeaveRequestPolicy.php
└── Services/
    └── DemandeService.php

resources/
└── views/
    ├── dashboard.blade.php
    ├── absence.blade.php
    ├── create.blade.php
    └── demande.blade.php

routes/
└── web.php
```

## 🔐 Sécurité

- Authentification via Laravel Jetstream
- Middleware d'authentification sur toutes les routes
- Policies pour l'autorisation
- Validation des données
- Protection CSRF
- Stockage sécurisé des fichiers

## 📊 Base de données

### Tables principales

1. **users** - Utilisateurs du système
2. **absence_requests** - Demandes de congés
3. **demandes** - Demandes d'absences
4. **sessions** - Sessions utilisateurs

## 🛠️ Commandes utiles

```bash
# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Créer un nouveau contrôleur
php artisan make:controller NomController

# Créer un nouveau modèle avec migration
php artisan make:model NomModele -m

# Créer une nouvelle migration
php artisan make:migration nom_migration

# Rollback migrations
php artisan migrate:rollback

# Rafraîchir la base de données
php artisan migrate:fresh --seed
```

## 🐛 Débogage

Laravel Debugbar est installé pour le développement :
```bash
php artisan debugbar:clear
```

## 📝 Configuration

Les types de congés et absences sont configurables dans :
`config/demandes.php`

## 🤝 Contribution

1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

MIT License

## 👨‍💻 Auteur

Projet de Gestion des Absences et Congés