<?php
/* Affiche un projet du tableau $projets (inc/config.php).
   URL : projet.php?p=reseau */

require __DIR__ . '/inc/config.php';

$cle = $_GET['p'] ?? '';

if (!isset($projets[$cle])) {
    http_response_code(404);
    $titre_page  = 'Projet introuvable';
    $page_active = 'projets.php';
    require __DIR__ . '/inc/header.php';
    ?>
    <h1 class="titre-page">Projet introuvable</h1>
    <section class="bloc">
        <p>Ce projet n'existe pas ou a été renommé. <a href="projets.php">Voir la liste des projets</a>.</p>
    </section>
    <?php
    require __DIR__ . '/inc/footer.php';
    exit;
}

$projet      = $projets[$cle];
$titre_page  = $projet['titre'];
$page_active = 'projets.php';
require __DIR__ . '/inc/header.php';
?>

<p class="retour"><a href="projets.php">Retour aux projets</a></p>

<h1 class="titre-page"><?= e($projet['titre']) ?></h1>

<section class="bloc">
    <h2>Description</h2>
    <p><?= e($projet['description']) ?></p>
</section>

<?php if (!empty($projet['image'])): ?>
<section class="bloc">
    <h2>Images</h2>
    <figure class="figure">
        <img src="<?= e($projet['image']) ?>" alt="<?= e($projet['alt'] ?? $projet['titre']) ?>">
    </figure>
</section>
<?php endif; ?>

<?php if (!empty($projet['liens'])): ?>
<section class="bloc">
    <h2>Liens</h2>
    <ul>
        <?php foreach ($projet['liens'] as $libelle => $url): ?>
            <li><a href="<?= e($url) ?>"><?= e($libelle) ?></a></li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
