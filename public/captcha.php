<?php
require __DIR__ . '/common.php';

$error = '';
if (posted()) {
    $challenge = $_SESSION['captcha'] ?? null;
    unset($_SESSION['captcha']);
    if (field($_POST, 'action') === 'actualiser') {
        go('captcha.php');
    }
    if ($challenge && trim(field($_POST, 'reponse')) === (string) array_sum($challenge)) {
        go('captcha.php', 'CAPTCHA validé. Le formulaire a été envoyé.');
    }
    $error = 'Réponse incorrecte ou défi expiré. Essayez le nouveau calcul.';
}
$_SESSION['captcha'] ??= [random_int(1, 9), random_int(1, 9)];
[$a, $b] = $_SESSION['captcha'];
page('TP 02 · CAPTCHA');
?>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <?php csrf(); ?>
    <label>Combien font <?= e($a) ?> + <?= e($b) ?> ?
        <input name="reponse" required inputmode="numeric" pattern="[0-9]+" autocomplete="off">
    </label>
    <button>Vérifier</button>
    <button name="action" value="actualiser" formnovalidate>Nouveau calcul</button>
</form>
<?php endPage(); ?>

