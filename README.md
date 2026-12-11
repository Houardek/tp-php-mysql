# TP 02 — CAPTCHA

## Lancement sous Windows avec XAMPP

1. Décompressez l’archive dans un dossier de travail.
2. Depuis le dossier qui contient ce README, lancez la commande suivante dans PowerShell.

```powershell
& C:/xampp/php/php.exe -d upload_max_filesize=5M -d post_max_size=6M -S 127.0.0.1:8000 -t public
```

3. Ouvrez [le menu des ateliers](http://127.0.0.1:8000/).

PHP 8.1 ou plus récent doit disposer de PDO MySQL, mbstring et fileinfo.

## Vérification

Faites une erreur volontaire pour obtenir un nouveau calcul, puis saisissez la somme exacte. Le bouton Nouveau calcul régénère aussi le défi.
