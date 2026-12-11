# Corrigé des six TP PHP et MySQL

## Lancement sous Windows avec XAMPP

1. Décompressez l’archive dans un dossier de travail.
2. Démarrez MySQL dans le panneau XAMPP. Ouvrez phpMyAdmin et importez `schema.sql`. Le script crée la base `tp_php_mysql` et ses trois tables.
3. Depuis le dossier qui contient ce README, lancez la commande suivante dans PowerShell.

```powershell
& C:/xampp/php/php.exe -d upload_max_filesize=5M -d post_max_size=6M -S 127.0.0.1:8000 -t public
```

4. Ouvrez [le menu des ateliers](http://127.0.0.1:8000/).

La connexion par défaut utilise `127.0.0.1:3306` et le compte local XAMPP `root` sans mot de passe. Si votre configuration diffère, renseignez les variables PowerShell `$env:TP_DB_HOST`, `$env:TP_DB_PORT`, `$env:TP_DB_USER` et `$env:TP_DB_PASSWORD` avant de lancer le serveur. PHP 8.1 ou plus récent doit disposer de PDO MySQL, mbstring et fileinfo. Le dossier `data` se crée au premier dépôt. Il doit rester à côté du dossier `public`.

## Parcours de vérification

| Atelier | Manipulation |
| --- | --- |
| 01 — CRUD | Ajoutez un contact, recherchez-le par nom, modifiez son e-mail puis confirmez sa suppression. |
| 02 — CAPTCHA | Faites une erreur volontaire pour obtenir un nouveau calcul, puis saisissez la somme exacte. Le bouton Nouveau calcul régénère aussi le défi. |
| 03 — Chat | Ouvrez le salon dans deux sessions de navigateur, choisissez deux pseudos et publiez un message. Le fil se met à jour toutes les trois secondes et affiche les 30 derniers messages. |
| 04 — Formulaire | Soumettez un e-mail incorrect et un mot de passe faible, corrigez les champs signalés puis vérifiez le récapitulatif. L’inscription crée le compte utilisé au TP 05. |
| 05 — Session | Ouvrez `profil.php` avant la connexion, connectez-vous avec le compte du TP 04, vérifiez le profil puis déconnectez-vous. |
| 06 — Upload | Déposez un fichier texte puis téléchargez-le et supprimez-le. Essayez ensuite un format refusé ou un fichier trop volumineux. Les dépôts sont accessibles dans la session qui les a créés. |

Les ateliers utilisent des requêtes PDO préparées, l’échappement des valeurs affichées et un jeton CSRF pour les formulaires. Les mots de passe sont hachés. Le CAPTCHA arithmétique sert à illustrer la validation d’un défi côté serveur.

## Branches Git

La branche `main` regroupe les six ateliers.

- `tp01-crud` — CRUD
- `tp02-captcha` — CAPTCHA
- `tp03-chat` — Chat
- `tp04-formulaire` — Formulaire
- `tp05-session` — Session
- `tp06-upload` — Upload

Clonez le fichier bundle puis choisissez un atelier.

```powershell
git clone .\TP-PHP-MySQL.bundle tp-php-mysql
cd tp-php-mysql
git switch tp01-crud
```
