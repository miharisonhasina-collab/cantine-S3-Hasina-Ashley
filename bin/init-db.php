<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

// Recree la base data/cantine.db a partir de schema.sql et seed.sql.
// A relancer chaque fois qu'on veut repartir des donnees de demonstration.
$pdo = Database::creer();

$nb = (int) $pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
echo "Base creee : " . Database::cheminParDefaut() . "\n";
echo "Reservations de demonstration : $nb\n";
