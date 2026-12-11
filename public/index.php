<?php
require __DIR__ . '/common.php';
page('Travaux pratiques PHP et MySQL');
?>
<ol class="cards">
    <?php foreach (ATELIERS as $url => $label): ?>
        <li><a href="<?= e($url) ?>"><?= e($label) ?></a></li>
    <?php endforeach; ?>
</ol>
<?php endPage(); ?>

