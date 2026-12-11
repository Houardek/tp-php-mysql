# TP 03 — Chat

## Lancement sous Windows avec XAMPP

1. Décompressez l’archive dans un dossier de travail.
2. Démarrez MySQL dans le panneau XAMPP. Ouvrez phpMyAdmin et importez `schema.sql`. Le script crée la base `tp_php_mysql` et la table de cet atelier.
3. Depuis le dossier qui contient ce README, lancez la commande suivante dans PowerShell.

```powershell
& C:/xampp/php/php.exe -d upload_max_filesize=5M -d post_max_size=6M -S 127.0.0.1:8000 -t public
```

4. Ouvrez [le menu des ateliers](http://127.0.0.1:8000/).

La connexion par défaut utilise `127.0.0.1:3306` et le compte local XAMPP `root` sans mot de passe. Si votre configuration diffère, renseignez les variables PowerShell `$env:TP_DB_HOST`, `$env:TP_DB_PORT`, `$env:TP_DB_USER` et `$env:TP_DB_PASSWORD` avant de lancer le serveur. PHP 8.1 ou plus récent doit disposer de PDO MySQL, mbstring et fileinfo.

## Vérification

Ouvrez le salon dans deux sessions de navigateur, choisissez deux pseudos et publiez un message. Le fil se met à jour toutes les trois secondes et affiche les 30 derniers messages.
