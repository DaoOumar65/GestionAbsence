@echo off
echo ==========================================
echo Installation du Systeme de Gestion
echo des Conges et Absences
echo ==========================================
echo.

REM Verifier si composer est installe
where composer >nul 2>nul
if %errorlevel% neq 0 (
    echo Composer n'est pas installe. Veuillez l'installer d'abord.
    pause
    exit /b 1
)

REM Verifier si PHP est installe
where php >nul 2>nul
if %errorlevel% neq 0 (
    echo PHP n'est pas installe. Veuillez l'installer d'abord.
    pause
    exit /b 1
)

echo Verification des prerequis... OK
echo.

REM Installer les dependances
echo Installation des dependances PHP...
call composer install

echo.
echo Installation des dependances JavaScript...
call npm install

REM Copier le fichier .env
if not exist .env (
    echo.
    echo Creation du fichier .env...
    copy .env.example .env
)

REM Generer la cle d'application
echo.
echo Generation de la cle d'application...
php artisan key:generate

REM Configuration de la base de donnees
echo.
echo Configuration de la base de donnees
set /p db_name="Nom de la base de donnees [gestionconge]: "
if "%db_name%"=="" set db_name=gestionconge

set /p db_user="Utilisateur MySQL [root]: "
if "%db_user%"=="" set db_user=root

set /p db_pass="Mot de passe MySQL: "

REM Executer les migrations
echo.
echo Execution des migrations...
php artisan migrate

REM Creer le lien symbolique
echo.
echo Creation du lien symbolique pour le storage...
php artisan storage:link

REM Demander si on veut creer des utilisateurs de test
echo.
set /p create_users="Voulez-vous creer des utilisateurs de test? (o/n) [o]: "
if "%create_users%"=="" set create_users=o

if /i "%create_users%"=="o" (
    echo Creation des utilisateurs de test...
    php artisan db:seed --class=UserSeeder
    echo.
    echo Utilisateurs crees:
    echo    - Admin: admin@example.com / password
    echo    - Manager: manager@example.com / password
    echo    - Employe: employee@example.com / password
)

REM Compiler les assets
echo.
echo Compilation des assets...
call npm run build

REM Nettoyer le cache
echo.
echo Nettoyage du cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo ==========================================
echo Installation terminee avec succes!
echo ==========================================
echo.
echo Pour demarrer le serveur de developpement:
echo   php artisan serve
echo.
echo L'application sera accessible sur:
echo   http://localhost:8000
echo.
echo ==========================================
pause
