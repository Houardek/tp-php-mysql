<?php
require __DIR__ . '/common.php';

if (!isset($_SESSION['membre'])) {
    go('session.php');
}

if (posted()) {
    $cookie = session_get_cookie_params();
    session_unset();
    session_destroy();
    if (ini_get('session.use_cookies')) {
        setcookie(session_name(), '', [
            'expires' => time() - 3600, 'path' => $cookie['path'], 'domain' => $cookie['domain'],
            'secure' => $cookie['secure'], 'httponly' => $cookie['httponly'], 'samesite' => $cookie['samesite'],
        ]);
    }
    go('session.php');
}

$member = query('SELECT nom, email FROM membres WHERE id = ?', [$_SESSION['membre']])->fetch(PDO::FETCH_ASSOC);
if (!$member) {
    unset($_SESSION['membre']);
    go('session.php');
}

page('TP 05 · Espace membre');
?>
<h2>Bonjour <?= e($member['nom']) ?></h2>
<p>Adresse e-mail du compte&nbsp;: <?= e($member['email']) ?></p>
<form method="post">
    <?php csrf(); ?>
    <button>Se déconnecter</button>
</form>
<?php endPage(); ?>

