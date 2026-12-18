<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Outils sur les dates AAAA-MM-JJ.
 * Aucune fonction ici ne lit l'horloge du serveur : la date du jour vient toujours du formulaire.
 */
final class Dates
{
    /**
     * Renvoie la date si le texte est au format AAAA-MM-JJ ET existe vraiment
     * (2026-02-30 n'existe pas), sinon null.
     */
    public static function analyser(string $texte): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte, new DateTimeZone('UTC'));

        return ($date !== false && $date->format('Y-m-d') === $texte) ? $date : null;
    }

    /**
     * Nombre de jours entre deux dates valides (négatif si la seconde est avant la première).
     */
    public static function ecart(string $de, string $a): int
    {
        $debut = self::analyser($de);
        $fin = self::analyser($a);

        return (int) $debut->diff($fin)->format('%r%a');
    }

    /**
     * Nombre de jours d'une période, premier et dernier jour compris.
     */
    public static function duree(string $debut, string $fin): int
    {
        return self::ecart($debut, $fin) + 1;
    }

    /**
     * Liste des jours (AAAA-MM-JJ) d'une période, premier et dernier jour compris.
     *
     * @return string[]
     */
    public static function jours(string $debut, string $fin): array
    {
        $jours = [];
        $jour = self::analyser($debut);
        $dernier = self::analyser($fin);

        while ($jour <= $dernier) {
            $jours[] = $jour->format('Y-m-d');
            $jour = $jour->modify('+1 day');
        }

        return $jours;
    }
}
