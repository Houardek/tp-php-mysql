<?php
require __DIR__ . '/common.php';

if (isset($_SESSION['membre'])) {
    go('profil.php');
}
$email = $error = '';
if (posted()) {
    $email = trim(field($_POST, 'email'));
    $password = field($_POST, 'password');
    $member = false;
    if (strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) <= 72) {
        $member = query('SELECT id, mot_de_passe FROM membres WHERE email = ?', [$email])->fetch(PDO::FETCH_ASSOC);
    }
    if ($member && password_verify($password, $member['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $_SESSION['membre'] = (int) $member['id'];
        go('profil.php');
    }
    $error = 'Adresse e-mail ou mot de passe incorrect.';
}
page('TP 05 · Connexion');
?>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <?php csrf(); ?>
    <label>E-mail <input required type="email" name="email" autocomplete="username" value="<?= e($email) ?>"></label>
    <label>Mot de passe <input required type="password" name="password" autocomplete="current-password"></label>
    <button>Se connecter</button>
</form>
<p><a href="formulaire.php">Créer un compte dans le TP 04</a></p>
<?php endPage(); ?>

