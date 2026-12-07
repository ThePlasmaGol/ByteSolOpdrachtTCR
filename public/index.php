<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';
require dirname(__DIR__) . '/src/view.php';

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Content-Security-Policy: default-src \'none\'; style-src \'self\'; form-action \'self\'; base-uri \'none\'; frame-ancestors \'none\'');

$page = $_GET['pagina'] ?? 'overzicht';
$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($page, ['overzicht'], true)) {
    render('message', ['title' => 'Pagina niet gevonden'], 404);
    return;
}

if ($method !== 'GET' && $method !== 'HEAD') {
    header('Allow: GET, HEAD');
    render('message', ['title' => 'Deze actie is niet beschikbaar'], 405);
    return;
}

try {
    $events = new EventRepository(openDatabase());

    switch ($page) {
        case 'overzicht':
            render('overview', ['title' => 'Evenementen in de buurt', 'events' => $events->all()]);
            break;
    }
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    render('message', [
        'title' => 'De agenda is tijdelijk niet beschikbaar',
        'message' => 'Probeer het over een paar minuten opnieuw.',
    ], 500);
}
