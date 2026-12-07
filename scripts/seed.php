<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$database = openDatabase();
$examples = [
    ['Buurtmarkt op het plein', '2026-12-12', 'Marktplein', 'Snuffel langs kraampjes met tweedehands boeken, planten en lokaal gemaakte spullen.'],
    ['Winterwandeling langs de kade', '2026-12-17', 'Startpunt bij de stadsbrug', 'Loop mee langs de verlichte kade. De wandeling duurt ongeveer een uur.'],
    ['Reparatiecafé', '2026-12-19', 'Buurthuis De Schakel', 'Neem een kapot apparaat of kledingstuk mee. Samen kijken we of het te repareren is.'],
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
