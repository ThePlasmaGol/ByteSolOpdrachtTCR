<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$database = openDatabase();
$examples = [
    [
        'Buurtmarkt op het plein',
        '2026-12-12',
        'Marktplein',
        'Snuffel tussen tweedehands boeken, planten en lokale producten. Op het plein staan buurtbewoners met kraampjes. Loop binnen tussen 10.00 en 14.00 uur.',
    ],
    [
        'Winterwandeling',
        '2026-12-17',
        'Stadsbrug',
        'Wandel met buurtgenoten een uur langs de verlichte kade.',
    ],
    [
        'Reparatiecafé',
        '2026-12-19',
        'Buurthuis De Schakel',
        'Neem iets kapots mee en probeer het samen te repareren.',
    ],
];

$database->exec('BEGIN IMMEDIATE');
try {
    if ((int) $database->query('SELECT COUNT(*) FROM events')->fetchColumn() !== 0) {
        $database->exec('ROLLBACK');
        fwrite(STDERR, "Voorbeelddata wordt alleen aan een lege database toegevoegd.\n");
        exit(1);
    }

    $events = new EventRepository($database);
    foreach ($examples as [$title, $date, $location, $description]) {
        $events->add(compact('title', 'location', 'description') + ['event_date' => $date]);
    }
    $database->exec('COMMIT');
} catch (Throwable $error) {
    $database->exec('ROLLBACK');
    throw $error;
}

echo "Drie fictieve evenementen toegevoegd.\n";
