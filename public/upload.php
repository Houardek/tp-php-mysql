<?php
require __DIR__ . '/common.php';

const MAX_SIZE = 5 * 1024 * 1024;
const TYPES = [
    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
    'gif' => 'image/gif', 'pdf' => 'application/pdf', 'txt' => 'text/plain',
];
const UPLOAD_ERRORS = [
    UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la limite de PHP.',
    UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la limite du formulaire.',
    UPLOAD_ERR_PARTIAL => 'Le fichier a été reçu partiellement.',
    UPLOAD_ERR_NO_FILE => 'Sélectionnez un fichier.',
    UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire PHP est absent.',
    UPLOAD_ERR_CANT_WRITE => 'PHP ne peut pas écrire sur le disque.',
    UPLOAD_ERR_EXTENSION => 'Une extension PHP a interrompu le transfert.',
];

$_SESSION['coffre'] ??= bin2hex(random_bytes(16));
$directory = dirname(__DIR__) . '/data/' . $_SESSION['coffre'];
$id = field($_GET, 'fichier');
$file = preg_match('/\A[a-f0-9]{32}\.(?:jpe?g|png|gif|pdf|txt)\z/', $id)
    ? $directory . '/' . $id : null;

if (isset($_GET['fichier']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!$file || !is_file($file)) {
        http_response_code(404);
        exit('Fichier introuvable.');
    }
    header('Content-Type: ' . TYPES[pathinfo($file, PATHINFO_EXTENSION)]);
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: attachment; filename="' . $id . '"');
    header('Content-Length: ' . filesize($file));
    readfile($file);
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)
    && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $error = 'Le transfert dépasse la taille autorisée par PHP.';
} elseif (posted()) {
    if (field($_POST, 'action') === 'supprimer') {
        if ($file && is_file($file) && unlink($file)) {
            go('upload.php', 'Fichier supprimé.');
        }
        $error = 'Suppression impossible.';
    } else {
        $upload = $_FILES['document'] ?? [];
        $code = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($code !== UPLOAD_ERR_OK) {
            $error = is_int($code) ? (UPLOAD_ERRORS[$code] ?? 'Erreur de transfert inconnue.') : 'Fichier invalide.';
        } else {
            $extension = strtolower(pathinfo(field($upload, 'name'), PATHINFO_EXTENSION));
            $temp = field($upload, 'tmp_name');
            if (!is_uploaded_file($temp) || $upload['size'] < 1 || $upload['size'] > MAX_SIZE) {
                $error = 'La taille du fichier doit être comprise entre 1 octet et 5 Mio.';
            } elseif (!isset(TYPES[$extension]) || (new finfo(FILEINFO_MIME_TYPE))->file($temp) !== TYPES[$extension]) {
                $error = 'Extension interdite ou type MIME incompatible.';
            } elseif (!is_dir($directory) && !mkdir($directory, 0700, true)) {
                $error = 'Impossible de créer le dossier de stockage.';
            } else {
                $name = bin2hex(random_bytes(16)) . '.' . $extension;
                if (move_uploaded_file($temp, $directory . '/' . $name)) {
                    go('upload.php', 'Fichier importé.');
                }
                $error = 'Impossible d’enregistrer le fichier.';
            }
        }
    }
}

$files = glob($directory . '/*') ?: [];
page('TP 06 · Téléversement de fichiers');
?>
<p>Formats acceptés : JPG, PNG, GIF, PDF et TXT. Taille maximale : 5 Mio par fichier.</p>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data">
    <?php csrf(); ?>
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_SIZE ?>">
    <label>Fichier <input name="document" type="file" required accept=".jpg,.jpeg,.png,.gif,.pdf,.txt"></label>
    <button>Importer</button>
</form>
<h2>Fichiers de cette session</h2>
<?php if (!$files): ?><p>Aucun fichier importé.</p><?php endif; ?>
<ul>
<?php foreach ($files as $path): $name = basename($path); ?>
    <li><a href="upload.php?fichier=<?= e($name) ?>" download>Télécharger <?= e($name) ?></a>
        <form class="inline" method="post" action="upload.php?fichier=<?= e($name) ?>"
            onsubmit="return confirm('Supprimer ce fichier ?')">
            <?php csrf(); ?>
            <button class="danger" name="action" value="supprimer">Supprimer</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
<?php endPage(); ?>

