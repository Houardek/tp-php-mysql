<?php
require __DIR__ . '/common.php';

$id = filter_var(field($_GET, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$nom = $email = $error = '';
if (posted()) {
    $nom = trim(field($_POST, 'nom'));
    $email = trim(field($_POST, 'email'));
    if (field($_POST, 'action') === 'supprimer' && $id) {
        $result = query('DELETE FROM contacts WHERE id = ?', [$id]);
        go('crud.php', $result->rowCount() ? 'Contact supprimé.' : 'Contact introuvable.');
    }
    if ($id && !query('SELECT id FROM contacts WHERE id = ?', [$id])->fetchColumn()) {
        go('crud.php', 'Contact introuvable.');
    }
    if ($nom === '' || mb_strlen($nom) > 100 || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Saisissez un nom (100 caractères maximum) et une adresse e-mail valide.';
    } elseif ($id) {
        query('UPDATE contacts SET nom = ?, email = ? WHERE id = ?', [$nom, $email, $id]);
        go('crud.php', 'Contact mis à jour.');
    } else {
        query('INSERT INTO contacts (nom, email) VALUES (?, ?)', [$nom, $email]);
        go('crud.php', 'Contact ajouté.');
    }
} elseif ($id) {
    $contact = query('SELECT nom, email FROM contacts WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC);
    if (!$contact) {
        go('crud.php', 'Contact introuvable.');
    }
    ['nom' => $nom, 'email' => $email] = $contact;
}

$search = trim(field($_GET, 'q'));
$needle = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
$contacts = query("SELECT id, nom, email FROM contacts WHERE nom LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!' ORDER BY nom, id", [$needle, $needle])->fetchAll(PDO::FETCH_ASSOC);
page('TP 01 · Gestion des contacts');
?>
<h2><?= $id ? 'Modifier un contact' : 'Ajouter un contact' ?></h2>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="crud.php<?= $id ? '?id=' . $id : '' ?>">
    <?php csrf(); ?>
    <label>Nom <input required name="nom" maxlength="100" value="<?= e($nom) ?>"></label>
    <label>E-mail <input required type="email" name="email" maxlength="254" value="<?= e($email) ?>"></label>
    <button><?= $id ? 'Enregistrer' : 'Ajouter' ?></button>
    <?php if ($id): ?><a href="crud.php">Annuler</a><?php endif; ?>
</form>
<h2>Contacts</h2>
<form action="crud.php">
    <label>Nom ou e-mail <input name="q" type="search" value="<?= e($search) ?>"></label>
    <button>Rechercher</button>
</form>
<table>
    <thead><tr><th>Nom</th><th>E-mail</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($contacts as $contact): ?>
        <tr><td><?= e($contact['nom']) ?></td><td><?= e($contact['email']) ?></td><td>
            <a href="crud.php?id=<?= e($contact['id']) ?>">Modifier</a>
            <form class="inline" method="post" action="crud.php?id=<?= e($contact['id']) ?>"
                onsubmit="return confirm('Supprimer ce contact ?')">
                <?php csrf(); ?>
                <button class="danger" name="action" value="supprimer">Supprimer</button>
            </form>
        </td></tr>
    <?php endforeach; ?>
    <?php if (!$contacts): ?><tr><td colspan="3">Aucun contact trouvé.</td></tr><?php endif; ?>
    </tbody>
</table>
<?php endPage(); ?>

