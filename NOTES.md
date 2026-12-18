# NOTES du binome

## Le binome

| | Nom et prenom | Numero d'etudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| etudiant A | ANDRIANTSEHENO Aina Ashley | ETU004861 | ainaashleyandriantseheno-coder |
| etudiant B | RANDRIAMIHARISON Hasina | ETU005083 | miharisonhasina-collab |

Adresse du depot public : 

---

## Aide-memoire

### Flight : lire un formulaire et reafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... controles, enregistrement ...

    Flight::render('accueil', [
        // memes cles que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requete preparee

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : meme principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numero cre.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// ecart en jours entre deux dates (negatif si la seconde est avant la premiere)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Verifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entiere : pas de virgule
```

Pour l'arrondi a la centaine superieure, les resultats a obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une methode avec `intdiv` ou avec `%` (le reste de la division), puis verifiez-la sur ces trois valeurs.

---

## Nos decisions

**Ou se trouve chaque regle** (un fichier par tache, pour limiter les conflits Git) :

| Regle | Fichier | Tache |
|---|---|---|
| Routes `POST /reserver` et `POST /annuler/@id` | `public/index.php` | T1, T6 |
| R1 (saisies), R2 (dates) | `src/Validation.php` | T2 |
| R3 (delai), R4 (disponibilite), B1 (bonus) | `src/Disponibilite.php` | T3 |
| R5, R6, R7 (montant) | `src/Tarif.php` | T5 |
| R8 (annulation, remboursement) | `src/Annulation.php` | T6 |
| Dates (validite, ecart, liste des jours) | `src/Dates.php` | commun |
| Jeux d'essai automatiques | `tests/jeux-essai.php` | T4, T7 |

**Choix faits :**

- Les controles renvoient `null` si tout va bien, sinon le message d'erreur (qui commence par « R1 : », « R2 : »...). La route enchaine les controles et s'arrete au premier refus.
- La date du jour vient uniquement du champ `date_jour` du formulaire. Aucun `date()`, `time()` ni `new DateTime()` sans argument dans le code. Si cette date n'est pas une vraie date, la demande est refusee (message « R2 » a la reservation, « R8 » a l'annulation), car R3, R5 et R8 ne peuvent pas etre calculees sans elle.
- Les couverts sont valides avec `ctype_digit` (uniquement des chiffres) : cela refuse `abc`, `12,5`, `-3`, `1e1` et `5.0`.
- L'argent reste en entiers : `intdiv` partout, aucun `round()`. L'arrondi a la centaine superieure est `intdiv($montant + 99, 100) * 100` (verifie : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100).
- La verification de R4 et l'enregistrement se font dans une transaction `BEGIN IMMEDIATE` : deux reservations envoyees en meme temps ne peuvent pas depasser 120 couverts a elles deux. Meme principe pour l'annulation.
- Toutes les requetes SQL sont preparees (`prepare` + `execute`).
- Bonus B1 : active par la constante `ACTIVER_B1` dans `public/index.php`. Le nom est compare en PHP avec `mb_strtolower` (le `LOWER()` de SQLite ne gere pas les lettres accentuees). **Attention** : avec B1 active, les cas ne sont independants que si on relance `php bin/init-db.php` entre deux essais (par exemple N2-09 chevauche un « Rakoto » enregistre par N1-17). Le script de test le fait automatiquement.
- Test automatique : `php tests/jeux-essai.php` rejoue tous les jeux d'essai (N1, N2, B1) avec une base neuve avant chaque cas. Resultat : 47 / 47. Pour un groupe seulement : `php tests/jeux-essai.php N1`, `N2` ou `B1`.

**Difficultes :**

- La date `2026-02-30` : `DateTime` la « corrige » en `2026-03-02` sans erreur. Solution : reformater la date obtenue et la comparer au texte saisi.
- eviter les erreurs de fuseau horaire et d'heure d'ete dans l'ecart en jours : toutes les dates sont lues en UTC, a minuit (`!Y-m-d`).

---

## Reponses aux questions de reflexion

### Niveau 1

1. Les controles du navigateur (`type="number"`, `type="date"`) sont faits cote client : on peut les contourner (outils de developpement, `curl`, formulaire modifie, autre navigateur). Le serveur recoit alors n'importe quoi. Seul le controle en PHP est fiable, et les navigateurs ne controlent pas tout (par exemple 2026-02-30 ou la limite de 5 jours).
2. La regle est appliquee dans la requete SQL de `Disponibilite::couvertsReserves()` (`src/Disponibilite.php`) avec `WHERE statut = 'confirmee'`. Si on l'oubliait, une reservation annulee continuerait de bloquer des places : Mme Hanta verrait des jours « complets » alors que la cuisine est libre, et refuserait des clients a tort (par exemple N1-22 serait refuse : 80 + 40 + 80 > 120).
3. Un ordre fixe rend le resultat previsible : le meme refus s'affiche toujours pour la meme saisie, et on ne calcule pas une disponibilite sur des dates qui n'existent pas. Exemple : nom vide (R1) et date de fin avant la date de debut (R2) en meme temps : seul « R1 » s'affiche. De meme, R3 suppose que les dates sont valides (R2) et R4 suppose des dates et des couverts valides.

### Niveau 2

1. Les nombres a virgule sont stockes en binaire et ne tombent pas juste : en PHP, `0.1 + 0.2 == 0.3` donne `false`, car 0,1 et 0,2 n'ont pas de representation exacte en binaire et la somme vaut 0,30000000000000004. Pour de l'argent, ces petites erreurs s'accumulent et faussent les montants et les comparaisons. Avec des entiers en Ariary, le calcul est exact.
2. Avec un `DELETE`, on perdrait par exemple : la date d'annulation et le montant rembourse (on ne pourrait plus justifier ce qu'on a rendu au client), et le fait que le client avait reserve (historique, statistiques, litiges). On perdrait aussi la trace du montant d'origine.
3. Avec la date du jour en parametre, un test donne toujours le meme resultat, quel que soit le jour ou on le lance (sinon « debut dans 2 jours » changerait chaque jour). On peut aussi simuler n'importe quelle date (une annulation 3 jours avant, ou la limite de 7 jours) sans attendre ni modifier l'horloge du serveur.