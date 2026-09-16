<?php
/* =========================================================================
   config.php  —  Le seul fichier à modifier pour changer le contenu du site.
   Aucun HTML ici : uniquement des données.
   ========================================================================= */

/* --- Identité ---------------------------------------------------------- */
$site = [
    'nom'     => 'Guillotin Alric',
    'titre'   => 'Portfolio',
    'email'   => 'alric.guillotin@yahoo.com',
];

/* --- Menu de navigation ------------------------------------------------ */
/* 'fichier' => 'libellé affiché' */
$menu = [
    'index.php'   => 'Accueil',
    'projets.php' => 'Projets',
];

/* --- Compétences (page d'accueil) -------------------------------------- */
$competences = [
    'C / C++',
    'C#',
    'SQL / MySQL',
    'HTML / CSS',
];

/* --- Projets -----------------------------------------------------------
   Pour ajouter un projet : copier un bloc, changer la clé (qui sert d'URL,
   ex. projet.php?p=reseau) et remplir les champs.
   - 'image' : laisser '' s'il n'y a pas d'image.
   - 'liens' : 'libellé' => 'adresse'. Tableau vide = section non affichée.
   ----------------------------------------------------------------------- */
$projets = [

    'reseau' => [
        'titre'       => 'Projet Réseau – Puissance 4 en C',
        'titre_liste' => 'Projet Réseau – Puissance 4 en C (client/serveur)',
        'description' => "Projet réalisé en BUT Informatique : création d’un serveur en C permettant à plusieurs "
                       . "clients de se connecter et de jouer à un Puissance 4 en réseau. "
                       . "Le serveur gère les connexions, les tours de jeu et la synchronisation entre joueurs.",
        'image'       => 'images/projet_reseau.png',
        'alt'         => 'Projet réseau',
        'liens'       => [
            // 'Code source (GitHub)' => 'https://github.com/...',
            // 'Démonstration (YouTube)' => 'https://youtube.com/...',
        ],
    ],

    'horreur' => [
        'titre'       => 'Mini jeu d’horreur',
        'titre_liste' => 'Mini jeu d’horreur – Projet personnel',
        'description' => "Projet personnel : développement d’un mini jeu d’horreur avec ambiance sonore, "
                       . "déplacements du joueur, gestion de la lumière et interactions simples. "
                       . "Le but était d’apprendre les bases du game design et de la programmation de gameplay.",
        'image'       => 'images/projet_horreur.png',
        'alt'         => "Mini jeu d'horreur",
        'liens'       => [
            // 'Code source (GitHub)' => 'https://github.com/...',
            // 'Démonstration (YouTube)' => 'https://youtube.com/...',
        ],
    ],

];

/* --- Petit raccourci d'échappement HTML -------------------------------- */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
