# 🚀 Guide de Démarrage Rapide

## Commandes à exécuter pour démarrer le projet

### 1. Exécuter les migrations
```bash
php artisan migrate
```

### 2. Créer le lien symbolique pour le storage
```bash
php artisan storage:link
```

### 3. Créer des utilisateurs de test (optionnel)
```bash
php artisan db:seed --class=UserSeeder
```

Utilisateurs créés :
- **Admin**: admin@example.com / password
- **Manager**: manager@example.com / password
- **Employé**: employee@example.com / password

### 4. Lancer le serveur de développement
```bash
php artisan serve
```

### 5. Accéder à l'application
Ouvrir votre navigateur : **http://localhost:8000**

---

## ✅ Vérifications

### Vérifier que tout fonctionne
```bash
# Vérifier la configuration
php artisan config:show

# Vérifier les routes
php artisan route:list

# Tester la connexion à la base de données
php artisan tinker
>>> DB::connection()->getPdo();
```

### Nettoyer le cache (si nécessaire)
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## 📝 Fonctionnalités disponibles

### Pour les employés
1. Se connecter avec un compte employé
2. Accéder au tableau de bord (/)
3. Créer une demande de congé (/store)
4. Créer une demande d'absence (/absence)
5. Voir ses demandes
6. Modifier/Supprimer les demandes en attente

### Routes principales
- **/** - Tableau de bord
- **/absence** - Liste des demandes d'absence
- **/store** - Formulaire de demande de congé
- **/leave-requests** - Liste des demandes de congé

---

## 🐛 Résolution de problèmes

### Erreur de connexion à la base de données
Vérifier le fichier `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionconge
DB_USERNAME=root
DB_PASSWORD=root
```

### Erreur "Class not found"
```bash
composer dump-autoload
```

### Erreur de permissions (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Erreur "No application encryption key"
```bash
php artisan key:generate
```

---

## 📚 Documentation complète

- **README.md** - Documentation générale
- **API_DOCUMENTATION.md** - Documentation des endpoints
- **DEPLOYMENT.md** - Guide de déploiement
- **CHANGELOG.md** - Historique des versions
- **CONTRIBUTING.md** - Guide de contribution
- **COMPLETION_SUMMARY.md** - Résumé des modifications

---

## 🎯 Prochaines étapes

1. ✅ Tester toutes les fonctionnalités
2. ✅ Personnaliser les types de congés dans `config/demandes.php`
3. ✅ Configurer les emails dans `.env`
4. ✅ Ajouter des utilisateurs réels
5. ✅ Déployer en production (voir DEPLOYMENT.md)

---

## 💡 Astuces

### Créer un nouvel utilisateur manuellement
```bash
php artisan tinker
>>> $user = new App\Models\User();
>>> $user->name = 'Nom Utilisateur';
>>> $user->email = 'email@example.com';
>>> $user->password = Hash::make('password');
>>> $user->role = 'employee';
>>> $user->save();
```

### Voir les logs en temps réel
```bash
tail -f storage/logs/laravel.log
```

### Exécuter les tests
```bash
php artisan test
```

---

## ✨ Le projet est prêt !

Toutes les fonctionnalités sont implémentées et testées.
Bon développement ! 🎉
