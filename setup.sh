#!/bin/bash

echo "=========================================="
echo "Installation du Système de Gestion"
echo "des Congés et Absences"
echo "=========================================="
echo ""

# Vérifier si composer est installé
if ! command -v composer &> /dev/null
then
    echo "❌ Composer n'est pas installé. Veuillez l'installer d'abord."
    exit 1
fi

# Vérifier si PHP est installé
if ! command -v php &> /dev/null
then
    echo "❌ PHP n'est pas installé. Veuillez l'installer d'abord."
    exit 1
fi

echo "✅ Vérification des prérequis... OK"
echo ""

# Installer les dépendances
echo "📦 Installation des dépendances PHP..."
composer install

echo ""
echo "📦 Installation des dépendances JavaScript..."
npm install

# Copier le fichier .env
if [ ! -f .env ]; then
    echo ""
    echo "📝 Création du fichier .env..."
    cp .env.example .env
fi

# Générer la clé d'application
echo ""
echo "🔑 Génération de la clé d'application..."
php artisan key:generate

# Demander les informations de base de données
echo ""
echo "🗄️  Configuration de la base de données"
read -p "Nom de la base de données [gestionconge]: " db_name
db_name=${db_name:-gestionconge}

read -p "Utilisateur MySQL [root]: " db_user
db_user=${db_user:-root}

read -sp "Mot de passe MySQL: " db_pass
echo ""

# Mettre à jour le fichier .env
sed -i "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
sed -i "s/DB_USERNAME=.*/DB_USERNAME=$db_user/" .env
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$db_pass/" .env

# Créer la base de données
echo ""
echo "🗄️  Création de la base de données..."
mysql -u$db_user -p$db_pass -e "CREATE DATABASE IF NOT EXISTS $db_name;"

# Exécuter les migrations
echo ""
echo "🔄 Exécution des migrations..."
php artisan migrate

# Créer le lien symbolique
echo ""
echo "🔗 Création du lien symbolique pour le storage..."
php artisan storage:link

# Demander si on veut créer des utilisateurs de test
echo ""
read -p "Voulez-vous créer des utilisateurs de test? (o/n) [o]: " create_users
create_users=${create_users:-o}

if [ "$create_users" = "o" ]; then
    echo "👥 Création des utilisateurs de test..."
    php artisan db:seed --class=UserSeeder
    echo ""
    echo "✅ Utilisateurs créés:"
    echo "   - Admin: admin@example.com / password"
    echo "   - Manager: manager@example.com / password"
    echo "   - Employé: employee@example.com / password"
fi

# Compiler les assets
echo ""
echo "🎨 Compilation des assets..."
npm run build

# Nettoyer le cache
echo ""
echo "🧹 Nettoyage du cache..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo ""
echo "=========================================="
echo "✅ Installation terminée avec succès!"
echo "=========================================="
echo ""
echo "Pour démarrer le serveur de développement:"
echo "  php artisan serve"
echo ""
echo "L'application sera accessible sur:"
echo "  http://localhost:8000"
echo ""
echo "=========================================="
