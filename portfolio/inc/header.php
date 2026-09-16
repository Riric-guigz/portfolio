<?php
/* En-tête commun à toutes les pages.
   Avant l'inclusion, une page peut définir :
     $titre_page  : titre affiché dans l'onglet du navigateur
     $page_active : nom du fichier à surligner dans le menu (ex. 'index.php') */

require_once __DIR__ . '/config.php';

$titre_page  = $titre_page  ?? $site['titre'];
$page_active = $page_active ?? basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre_page) ?> — <?= e($site['nom']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<a class="skip" href="#contenu">Aller au contenu</a>

<div class="page">

    <header class="rail">
        <p class="rail__nom"><a href="index.php"><?= e($site['nom']) ?></a></p>

        <nav class="rail__nav" aria-label="Navigation principale">
            <ul>
                <?php foreach ($menu as $fichier => $libelle): ?>
                    <li>
                        <a href="<?= e($fichier) ?>"<?= $fichier === $page_active ? ' aria-current="page"' : '' ?>>
                            <?= e($libelle) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <p class="rail__contact">
            <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
        </p>
    </header>

    <main class="contenu" id="contenu">
