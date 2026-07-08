@echo off
REM Démarre le site "Agence Voyages" en local avec le serveur PHP intégré.
REM Prérequis : MySQL doit être démarré (via Laragon) et la base "agence_voyages" doit exister.

set PHP_EXE=C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe
set SITE_DIR=%~dp0wordpress

if not exist "%PHP_EXE%" (
    echo PHP introuvable a l'emplacement attendu : %PHP_EXE%
    echo Modifiez la variable PHP_EXE dans ce fichier si votre installation Laragon/PHP est differente.
    pause
    exit /b 1
)

echo Demarrage du site sur http://localhost:8090/ ...
echo Identifiants admin WordPress : admin / AgenceVoyages2026!
echo (pensez a changer ce mot de passe avant toute mise en ligne)
echo.
echo Appuyez sur Ctrl+C pour arreter le serveur.
echo.

"%PHP_EXE%" -S localhost:8090 -t "%SITE_DIR%"
