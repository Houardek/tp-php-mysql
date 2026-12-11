<?php
declare(strict_types=1);

date_default_timezone_set('Africa/Casablanca');
session_start(['use_strict_mode' => 1, 'cookie_httponly' => 1, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e(string|int $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $source, string $key): string {
    return is_string($source[$key] ?? null) ? $source[$key] : '';
}

function posted(): bool {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (!hash_equals($_SESSION['csrf'], field($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Formulaire expiré. Rechargez la page.');
    }
    return true;
}

function csrf(): void {
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function go(string $url, string $message = ''): never {
    if ($message !== '') {
        $_SESSION['flash'][$url] = $message;
    }
    header('Location: ' . $url, true, 303);
    exit;
}

function query(string $sql, array $params = []): PDOStatement {
    static $db;
    if (!$db) {
        try {
            $host = getenv('TP_DB_HOST') ?: '127.0.0.1';
            $port = getenv('TP_DB_PORT') ?: '3306';
            $db = new PDO("mysql:host=$host;port=$port;dbname=tp_php_mysql;charset=utf8mb4",
                getenv('TP_DB_USER') ?: 'root', getenv('TP_DB_PASSWORD') ?: '',
                [PDO::ATTR_EMULATE_PREPARES => false]);
        } catch (PDOException $error) {
            http_response_code(503);
            exit('Connexion MySQL impossible. Démarrez MySQL et importez schema.sql.');
        }
    }
    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement;
}

const ATELIERS = [
    'crud.php' => 'CRUD', 'captcha.php' => 'CAPTCHA', 'chat.php' => 'Chat',
    'formulaire.php' => 'Formulaire', 'session.php' => 'Session', 'upload.php' => 'Upload',
];

function page(string $title): void {
    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'
        . e($title) . '</title><link rel="stylesheet" href="style.css"><body><header><nav><a href="index.php">Les six TP</a>';
    foreach (ATELIERS as $url => $label) {
        echo '<a href="' . e($url) . '">' . e($label) . '</a>';
    }
    echo '</nav></header><main><h1>' . e($title) . '</h1>';
    $route = basename($_SERVER['SCRIPT_NAME']);
    if (isset($_SESSION['flash'][$route])) {
        echo '<p class="notice" role="status">' . e($_SESSION['flash'][$route]) . '</p>';
        unset($_SESSION['flash'][$route]);
    }
}

function endPage(): void {
    echo '</main></body></html>';
}

