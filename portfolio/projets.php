<?php
$titre_page  = 'Mes projets';
$page_active = 'projets.php';
require __DIR__ . '/inc/header.php';
?>

<h1 class="titre-page">Mes projets</h1>

<section class="bloc">
    <h2>Liste des projets</h2>

    <ul class="liste-projets">
        <?php foreach ($projets as $cle => $projet): ?>
            <li>
                <a href="projet.php?p=<?= e(urlencode($cle)) ?>">
                    <?= e($projet['titre_liste'] ?? $projet['titre']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
