# Portfolio — version HTML statique

Compatible GitHub Pages : aucun serveur particulier requis, tout s'ouvre
directement dans un navigateur ou une fois déposé sur GitHub Pages.

## Organisation

```
index.html            page d'accueil
projets.html          liste des projets
projet-reseau.html    fiche du projet Puissance 4
projet-horreur.html   fiche du mini jeu d'horreur
assets/css/style.css  style unique
images/               images des projets
```

## Modifier le contenu

Chaque page est un fichier HTML indépendant : le texte, les titres et les
liens se modifient directement dedans, avec un éditeur de texte classique.
Le menu et le pied de page sont répétés dans chaque fichier (pas d'inclusion
possible en HTML pur) : pour changer un intitulé de menu ou l'adresse mail,
il faut le faire dans les 4 fichiers.

## Ajouter un projet

Dupliquer `projet-reseau.html`, renommer la copie, changer le titre, le
texte et l'image, puis ajouter un lien vers cette page dans `projets.html`.

## Publier sur GitHub Pages

Déposer ces fichiers à la racine du dépôt (ou du dossier configuré comme
source dans Settings → Pages), avec `index.html` à la racine.
