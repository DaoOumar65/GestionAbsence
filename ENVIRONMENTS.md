# Configuration des environnements

## Développement (.env.development)

```env
APP_NAME="Gestion Congés - Dev"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionconge_dev
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log
```

## Test (.env.testing)

```env
APP_NAME="Gestion Congés - Test"
APP_ENV=testing
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionconge_test
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=array
QUEUE_CONNECTION=sync
SESSION_DRIVER=array
```

## Staging (.env.staging)

```env
APP_NAME="Gestion Congés - Staging"
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://staging.votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionconge_staging
DB_USERNAME=staging_user
DB_PASSWORD=mot_de_passe_securise

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username
MAIL_PASSWORD=votre_password
MAIL_ENCRYPTION=tls

LOG_CHANNEL=daily
LOG_LEVEL=info
```

## Production (.env.production)

```env
APP_NAME="Gestion Congés"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionconge
DB_USERNAME=prod_user
DB_PASSWORD=mot_de_passe_tres_securise

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="${APP_NAME}"

LOG_CHANNEL=daily
LOG_LEVEL=error

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Sentry pour le monitoring (optionnel)
SENTRY_LARAVEL_DSN=votre_sentry_dsn

# Backup (optionnel)
BACKUP_DISK=s3
AWS_ACCESS_KEY_ID=votre_access_key
AWS_SECRET_ACCESS_KEY=votre_secret_key
AWS_DEFAULT_REGION=eu-west-1
AWS_BUCKET=votre-bucket
```

## Variables importantes

### Sécurité
- `APP_KEY` : Généré automatiquement avec `php artisan key:generate`
- `APP_DEBUG` : TOUJOURS false en production
- `APP_ENV` : Définit l'environnement (local, staging, production)

### Base de données
- Utilisez des utilisateurs MySQL différents par environnement
- Mots de passe forts en production
- Sauvegardez régulièrement

### Email
- Utilisez `log` en développement
- Utilisez `array` pour les tests
- Configurez SMTP en production

### Cache & Sessions
- `file` pour développement
- `redis` pour production (meilleure performance)

### Logs
- `stack` ou `single` en développement
- `daily` en production (rotation automatique)

## Bonnes pratiques

1. **Ne jamais commiter le fichier .env**
2. **Utiliser des mots de passe différents par environnement**
3. **Documenter toutes les nouvelles variables**
4. **Utiliser des valeurs par défaut sensées**
5. **Tester les configurations avant le déploiement**

## Commandes utiles

```bash
# Copier un environnement
cp .env.example .env.production

# Valider la configuration
php artisan config:show

# Nettoyer le cache de configuration
php artisan config:clear

# Mettre en cache la configuration (production)
php artisan config:cache
```
