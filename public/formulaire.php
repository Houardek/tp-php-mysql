<?php
require __DIR__ . '/common.php';

$nom = $email = '';
$errors = [];
if (posted()) {
    $nom = trim(field($_POST, 'nom'));
    $email = trim(field($_POST, 'email'));
    $password = field($_POST, 'password');
    if ($nom === '' || mb_strlen($nom) > 100) {
        $errors['nom'] = 'Saisissez un nom de 1 à 100 caractères.';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Saisissez une adresse e-mail valide.';
    }
    if (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, chr(0))
        || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password)
        || !preg_match('/[0-9]/', $password) || !preg_match('/[^\p{L}\p{N}\s]/u', $password)) {
        $errors['password'] = 'Utilisez au moins 12 caractères, avec majuscule, minuscule, chiffre et symbole (72 octets maximum).';
    }
    if (!$errors) {
        try {
            query('INSERT INTO membres (nom, email, mot_de_passe) VALUES (?, ?, ?)',
                [$nom, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['inscription'] = ['nom' => $nom, 'email' => $email];
            go('formulaire.php');
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) !== 1062) {
                throw $error;
            }
            $errors['email'] = 'Cette adresse est déjà inscrite.';
        }
    }
}

$inscription = $_SESSION['inscription'] ?? null;
unset($_SESSION['inscription']);
page('TP 04 · Inscription');
?>
<?php if ($inscription): ?>
    <section class="notice" role="status">
        <h2>Inscription validée</h2>
        <dl><dt>Nom</dt><dd><?= e($inscription['nom']) ?></dd>
            <dt>E-mail</dt><dd><?= e($inscription['email']) ?></dd></dl>
        <a href="session.php">Ouvrir la page de connexion</a>
    </section>
<?php endif; ?>
<form method="post" novalidate>
    <?php csrf(); ?>
    <label>Nom <input required name="nom" maxlength="100" autocomplete="name" value="<?= e($nom) ?>"></label>
    <?php if (isset($errors['nom'])): ?><span class="error"><?= e($errors['nom']) ?></span><?php endif; ?>
    <label>E-mail <input required name="email" type="email" maxlength="254" autocomplete="email" value="<?= e($email) ?>"></label>
    <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
    <label>Mot de passe <input required name="password" type="password" autocomplete="new-password"
        aria-describedby="password-help"></label>
    <p id="password-help">12 caractères minimum, avec une majuscule, une minuscule, un chiffre et un symbole.</p>
    <?php if (isset($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
    <button>S’inscrire</button>
</form>
<?php endPage(); ?>

