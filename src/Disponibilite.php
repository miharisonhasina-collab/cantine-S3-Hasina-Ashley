<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Disponibilite
{
    public const DELAI_MIN = 2;          
    public const CAPACITE_JOUR = 120;    

    public static function delai(string $dateJour, string $debut): ?string
    {
        if (Dates::ecart($dateJour, $debut) < self::DELAI_MIN) {
            return 'R3 : le premier jour doit être au moins ' . self::DELAI_MIN
                . ' jours après la date du jour (' . $dateJour . ').';
        }

        return null;
    }

    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
               FROM reservations
              WHERE statut = 'confirmee'
                AND date_debut <= :jour
                AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    public static function verifier(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        foreach (Dates::jours($debut, $fin) as $jour) {
            $reserves = self::couvertsReserves($pdo, $jour);
            if ($reserves + $couverts > self::CAPACITE_JOUR) {
                $reste = max(0, self::CAPACITE_JOUR - $reserves);

                return "R4 : le $jour, il ne reste que $reste couvert(s) sur "
                    . self::CAPACITE_JOUR . " ($reserves déjà réservés, $couverts demandés).";
            }
        }

        return null;
    }
}
