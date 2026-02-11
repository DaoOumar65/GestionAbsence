# Guide de Déploiement

## Étapes de déploiement

### 1. Préparation du serveur
```bash
# Mettre à jour le système
sudo apt update && sudo apt upgrade -y

# Installer PHP 8.1 et extensions
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd

# Installer Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Installer MySQL
sudo apt install mysql-server
```

### 2. Configuration de la base de données
```sql
CREATE DATABASE gestionconge;
CREATE USER 'gestionconge_user'@'localhost' IDENTIFIED BY 'mot_de_passe_securise';
GRANT ALL PRIVILEGES ON gestionconge.* TO 'gestionconge_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Déploiement de l'application
```bash
# Cloner le projet
cd /var/www
git clone votre-repo.git gestionconge
cd gestionconge/ACCO

# Installer les dépendances
composer install --optimize-autoloader --no-dev

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Éditer .env avec les bonnes valeurs
nano .env
```

### 4. Configuration .env pour production
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionconge
DB_USERNAME=gestionconge_user
DB_PASSWORD=mot_de_passe_securise

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-app
MAIL_ENCRYPTION=tls
```

### 5. Migrations et optimisations
```bash
# Exécuter les migrations
php artisan migrate --force

# Créer le lien symbolique
php artisan storage:link

# Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Définir les permissions
sudo chown -R www-data:www-data /var/www/gestionconge
sudo chmod -R 755 /var/www/gestionconge
sudo chmod -R 775 /var/www/gestionconge/ACCO/storage
sudo chmod -R 775 /var/www/gestionconge/ACCO/bootstrap/cache
```

### 6. Configuration Nginx
```nginx
server {
    listen 80;
    server_name votre-domaine.com;
    root /var/www/gestionconge/ACCO/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 7. SSL avec Let's Encrypt
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d votre-domaine.com
```

### 8. Configuration du Cron pour les tâches planifiées
```bash
crontab -e
# Ajouter cette ligne :
* * * * * cd /var/www/gestionconge/ACCO && php artisan schedule:run >> /dev/null 2>&1
```

### 9. Redémarrer les services
```bash
sudo systemctl restart nginx
sudo systemctl restart php8.1-fpm
```

## Maintenance

### Mise à jour de l'application
```bash
cd /var/www/gestionconge/ACCO
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Sauvegarde de la base de données
```bash
mysqldump -u gestionconge_user -p gestionconge > backup_$(date +%Y%m%d).sql
```

### Logs
```bash
# Voir les logs Laravel
tail -f /var/www/gestionconge/ACCO/storage/logs/laravel.log

# Voir les logs Nginx
tail -f /var/log/nginx/error.log
```

## Sécurité

1. Toujours utiliser HTTPS
2. Garder APP_DEBUG=false en production
3. Utiliser des mots de passe forts
4. Mettre à jour régulièrement les dépendances
5. Configurer un pare-feu (UFW)
6. Limiter l'accès SSH

## Support

Pour toute question, consulter la documentation Laravel : https://laravel.com/docs
