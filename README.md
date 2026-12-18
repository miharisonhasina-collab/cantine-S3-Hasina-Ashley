# Cantine Tsara Sakafo : projet de depart (TP S3)

Site de reservation de repas pour la cantine Tsara Sakafo, a Antananarivo.
Une seule page : un formulaire et la liste des reservations.

**L'enonce du TP est dans [`ENONCE.md`](ENONCE.md).** Commencez par le lire en entier.

## Demarrer

```bash
composer install        # installe Flight
php bin/init-db.php     # cree la base data/cantine.db avec les donnees de demonstration
composer start          # lance le site sur http://localhost:8000
```

Pour repartir des donnees d'origine, relancez `php bin/init-db.php`.

## Structure

```
public/index.php     routes Flight (seule la page d'accueil existe)
views/accueil.php    la page unique (formulaire + liste)
src/Database.php     connexion a la base SQLite
schema.sql           tables menus et reservations
seed.sql             donnees de demonstration
bin/init-db.php      recree la base
modeles/             modeles de journaux a copier dans journal/
journal/             vos journaux (un par personne)
ENONCE.md            le sujet
AIDE-GIT.md          creer le depot, pousser, cloner
NOTES.md             aide-memoire et reponses du binome
```

## Prerequis

PHP 8.1 ou plus (avec les extensions `pdo_sqlite` et `mbstring`), Composer, Git.
