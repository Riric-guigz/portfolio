<?php
$titre_page  = 'Portfolio';
$page_active = 'index.php';
require __DIR__ . '/inc/header.php';
?>

<h1 class="titre-page"><?= e($site['nom']) ?></h1>

<section class="bloc">
    <h2>Présentation</h2>
    <p>
        Je suis GUILLOTIN Alric, élève en première année de BUT Informatique.
        Au cours de l'année, j'ai acquis des bases en C, C++, C#, SQL, MySQL
        et j'ai complété mes acquis en HTML et CSS.
    </p>
</section>

<section class="bloc">
    <h2>Compétences</h2>
    <ul class="liste-competences">
        <?php foreach ($competences as $competence): ?>
            <li><?= e($competence) ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="bloc">
    <h2>Contact</h2>
    <p><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
