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

if (!in_array($page, ['overzicht', 'evenement', 'toevoegen'], true)) {
    render('message', ['title' => 'Pagina niet gevonden'], 404);
    return;
}

if ($method !== 'GET' && $method !== 'HEAD' && !($method === 'POST' && $page === 'toevoegen')) {
    header('Allow: ' . ($page === 'toevoegen' ? 'GET, HEAD, POST' : 'GET, HEAD'));
    render('message', ['title' => 'Deze actie is niet beschikbaar'], 405);
    return;
}

try {
    $events = new EventRepository(openDatabase());

    switch ($page) {
        case 'overzicht':
            startSession();
            $notice = $_SESSION['event_added'] ?? false;
            unset($_SESSION['event_added']);
            session_write_close();
            render('overview', ['title' => 'Evenementen in de buurt', 'events' => $events->all(), 'notice' => $notice]);
            break;

        case 'evenement':
            $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $event = $id ? $events->find($id) : null;
            if ($event === null) {
                render('message', ['title' => 'Evenement niet gevonden'], 404);
                break;
            }
            render('detail', ['title' => $event['title'], 'event' => $event]);
            break;

        case 'toevoegen':
            startSession();
            $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
            $token = $_SESSION['csrf'];
            $form = new EventForm();
            $values = $form->values($_POST);
            $errors = [];
            $formError = null;
            $status = 200;

            if ($method === 'POST') {
                $submittedToken = $_POST['csrf'] ?? '';
                if (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
                    $formError = 'Je sessie is verlopen. Verstuur het formulier opnieuw.';
                    $status = 403;
                } else {
                    $errors = $form->errors($values);
                    $status = 422;
                    if ($errors === []) {
                        $events->add($values);
                        $_SESSION['event_added'] = true;
                        session_write_close();
                        header('Location: ./', true, 303);
                        return;
                    }
                }
            }

            session_write_close();
            render('form', [
                'title' => 'Evenement plaatsen',
                'values' => $values,
                'errors' => $errors,
                'formError' => $formError,
                'token' => $token,
            ], $status);
            break;
    }
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    render('message', [
        'title' => 'De agenda is tijdelijk niet beschikbaar',
        'message' => 'Probeer het over een paar minuten opnieuw.',
    ], 500);
}
