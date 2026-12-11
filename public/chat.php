<?php
require __DIR__ . '/common.php';

$error = '';
$body = '';
$nickname = $_SESSION['pseudo'] ?? '';
if (posted()) {
    if (field($_POST, 'action') === 'pseudo') {
        $nickname = trim(field($_POST, 'pseudo'));
        if ($nickname !== '' && mb_strlen($nickname) <= 40) {
            $_SESSION['pseudo'] = $nickname;
            go('chat.php');
        }
        $error = 'Le pseudonyme doit contenir de 1 à 40 caractères.';
    } else {
        $body = trim(field($_POST, 'message'));
        if ($nickname !== '' && $body !== '' && mb_strlen($body) <= 500) {
            query('INSERT INTO messages (pseudo, corps) VALUES (?, ?)', [$nickname, $body]);
            go('chat.php');
        }
        $error = 'Choisissez un pseudonyme et saisissez un message de 1 à 500 caractères.';
    }
}

$messages = array_reverse(query(
    'SELECT pseudo, corps, UNIX_TIMESTAMP(cree_le) AS instant FROM messages ORDER BY id DESC LIMIT 30'
)->fetchAll(PDO::FETCH_ASSOC));

if (field($_GET, 'fil') === '1') {
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    foreach ($messages as &$message) {
        $message['heure'] = date('d/m/Y H:i:s', (int) $message['instant']);
        unset($message['instant']);
    }
    unset($message);
    echo json_encode($messages, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

page('TP 03 · Salon de discussion');
?>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <?php csrf(); ?>
    <label>Pseudonyme <input required name="pseudo" maxlength="40" value="<?= e($nickname) ?>"></label>
    <button name="action" value="pseudo">Choisir ce pseudonyme</button>
</form>
<h2>Les 30 derniers messages</h2>
<p><a href="chat.php">Actualiser le salon</a></p>
<ol id="messages">
    <?php foreach ($messages as $message): ?>
        <li><?= e(date('d/m/Y H:i:s', (int) $message['instant'])) ?> ·
            <strong><?= e($message['pseudo']) ?></strong> — <?= e($message['corps']) ?></li>
    <?php endforeach; ?>
</ol>
<?php if (isset($_SESSION['pseudo'])): ?>
    <form method="post">
        <?php csrf(); ?>
        <label>Message <textarea required name="message" maxlength="500"><?= e($body) ?></textarea></label>
        <button>Envoyer</button>
    </form>
<?php endif; ?>
<script src="chat.js" defer></script>
<?php endPage(); ?>

