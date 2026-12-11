# TP 06 — Upload

## Lancement sous Windows avec XAMPP

1. Décompressez l’archive dans un dossier de travail.
2. Depuis le dossier qui contient ce README, lancez la commande suivante dans PowerShell.

```powershell
& C:/xampp/php/php.exe -d upload_max_filesize=5M -d post_max_size=6M -S 127.0.0.1:8000 -t public
```

3. Ouvrez [le menu des ateliers](http://127.0.0.1:8000/).

PHP 8.1 ou plus récent doit disposer de PDO MySQL, mbstring et fileinfo. Le dossier `data` se crée au premier dépôt. Il doit rester à côté du dossier `public`.

## Vérification

Déposez un fichier texte puis téléchargez-le et supprimez-le. Essayez ensuite un format refusé ou un fichier trop volumineux. Les dépôts sont accessibles dans la session qui les a créés.
