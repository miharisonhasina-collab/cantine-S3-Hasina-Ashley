<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * T2 : règles R1 (saisies) et R2 (dates).
 * Chaque fonction renvoie null si tout est correct, sinon le message d'erreur
 * (qui commence par le numéro de la règle).
 */
final class Validation
{
    public const NOM_MAX = 40;
    public const COUVERTS_MIN = 1;
    public const COUVERTS_MAX = 50;
    public const DUREE_MAX = 5;

    /**
     * R1 : nom de 1 à 40 caractères (espaces de début et de fin enlevés),
     * couverts entier de 1 à 50, menu existant.
     */
    public static function saisies(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        $client = trim($client);
        $longueur = mb_strlen($client, 'UTF-8');
        if ($longueur < 1 || $longueur > self::NOM_MAX) {
            return 'R1 : le nom du client doit compter de 1 à ' . self::NOM_MAX . ' caractères.';
        }

        // Uniquement des chiffres : refuse « abc », « 12,5 », « -3 », « 1e1 », « 5.0 ».
        $couverts = trim($couverts);
        if (
            $couverts === ''
            || !ctype_digit($couverts)
            || strlen($couverts) > 3
            || (int) $couverts < self::COUVERTS_MIN
            || (int) $couverts > self::COUVERTS_MAX
        ) {
            return 'R1 : le nombre de couverts par jour doit être un entier de '
                . self::COUVERTS_MIN . ' à ' . self::COUVERTS_MAX . '.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /**
     * R2 : deux dates AAAA-MM-JJ qui existent, fin pas avant début, 5 jours au plus.
     */
    public static function dates(string $debut, string $fin): ?string
    {
        if (Dates::analyser($debut) === null || Dates::analyser($fin) === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister (exemple : 2026-04-10).';
        }

        if ($fin < $debut) { // les dates AAAA-MM-JJ se comparent comme du texte
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        if (Dates::duree($debut, $fin) > self::DUREE_MAX) {
            return 'R2 : la réservation dure au plus ' . self::DUREE_MAX . ' jours (premier et dernier jour compris).';
        }

        return null;
    }
}
