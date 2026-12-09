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

$allowed = [
    'overzicht' => ['GET', 'HEAD'],
    'evenement' => ['GET', 'HEAD'],
    'toevoegen' => ['GET', 'HEAD', 'POST'],
    'inloggen' => ['GET', 'HEAD', 'POST'],
    'uitloggen' => ['POST'],
    'verwijderen' => ['GET', 'HEAD', 'POST'],
];

if (!is_string($page) || !isset($allowed[$page])) {
    render('message', ['title' => 'Pagina niet gevonden'], 404);
    return;
}

if (!in_array($method, $allowed[$page], true)) {
    header('Allow: ' . implode(', ', $allowed[$page]));
    render('message', ['title' => 'Deze actie is niet beschikbaar'], 405);
    return;
}

try {
    $database = openDatabase();
    $events = new EventRepository($database);
    $accounts = new AccountRepository($database);
    startSession();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    $token = $_SESSION['csrf'];
    $viewer = isset($_SESSION['account_id']) ? $accounts->find($_SESSION['account_id']) : null;
    header('Cache-Control: no-store');

    switch ($page) {
        case 'inloggen':
            $publishing = ($_GET['vervolg'] ?? '') === 'plaatsen';
            $target = $publishing ? '?pagina=toevoegen' : './';
            if ($viewer !== null) {
                header('Location: ' . $target, true, 303);
                return;
            }
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $error = null;
            $status = 200;
            if ($method === 'POST') {
                if (!csrfMatches($_POST['csrf'] ?? null)) {
                    $error = 'Je sessie is verlopen. Probeer opnieuw in te loggen.';
                    $status = 403;
                } else {
                    $accountId = is_string($username) && is_string($password) && strlen($password) <= 72
                        ? $accounts->authenticate($username, $password)
                        : null;
                    if ($accountId !== null) {
                        if (!session_regenerate_id(true)) {
                            throw new RuntimeException('De sessie kon niet worden vernieuwd.');
                        }
                        $_SESSION = ['account_id' => $accountId, 'csrf' => bin2hex(random_bytes(32))];
                        header('Location: ' . $target, true, 303);
                        return;
                    }
                    $error = 'Gebruikersnaam of wachtwoord is onjuist.';
                    $status = 401;
                }
            }
            render('login', [
                'title' => 'Inloggen',
                'token' => $token,
                'publishing' => $publishing,
                'username' => is_string($username) ? $username : '',
                'error' => $error,
            ], $status);
            break;

        case 'uitloggen':
            if (!csrfMatches($_POST['csrf'] ?? null)) {
                render('message', ['title' => 'Sessie verlopen'], 403);
                break;
            }
            if (!session_regenerate_id(true)) {
                throw new RuntimeException('De sessie kon niet worden vernieuwd.');
            }
            $_SESSION = [];
            header('Location: ./', true, 303);
            break;

        case 'overzicht':
            $notice = $_SESSION['notice'] ?? '';
            unset($_SESSION['notice']);
            session_write_close();
            render('overview', ['title' => 'Evenementen in de buurt', 'events' => $events->all(), 'notice' => $notice, 'viewer' => $viewer, 'token' => $token]);
            break;

        case 'evenement':
            $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $event = $id ? $events->find($id) : null;
            if ($event === null) {
                render('message', ['title' => 'Evenement niet gevonden'], 404);
                break;
            }
            render('detail', ['title' => $event['title'], 'event' => $event, 'viewer' => $viewer, 'token' => $token]);
            break;

        case 'verwijderen':
            $navigation = ['viewer' => $viewer, 'token' => $token];
            if (($viewer['role'] ?? null) !== 'admin') {
                render('message', ['title' => 'Alleen beheerders kunnen evenementen verwijderen'] + $navigation, 403);
                break;
            }
            if ($method === 'POST' && !csrfMatches($_POST['csrf'] ?? null)) {
                render('message', ['title' => 'Sessie verlopen'] + $navigation, 403);
                break;
            }
            $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($method === 'POST' && $id && $events->delete($id)) {
                $_SESSION['notice'] = 'Het evenement is verwijderd uit de agenda.';
                header('Location: ./', true, 303);
                break;
            }
            $event = $method !== 'POST' && $id ? $events->find($id) : null;
            if ($event === null) {
                render('message', ['title' => 'Evenement niet gevonden'] + $navigation, 404);
                break;
            }
            render('delete', ['title' => 'Evenement verwijderen', 'event' => $event] + $navigation);
            break;

        case 'toevoegen':
            if ($viewer === null) {
                if ($method === 'POST') {
                    render('message', ['title' => 'Log in om een evenement te plaatsen'], 403);
                    break;
                }
                header('Location: ?pagina=inloggen&vervolg=plaatsen', true, 303);
                break;
            }
            $form = new EventForm();
            $values = $form->values($_POST);
            $errors = [];
            $formError = null;
            $status = 200;

            if ($method === 'POST') {
                if (!csrfMatches($_POST['csrf'] ?? null)) {
                    $formError = 'Je sessie is verlopen. Verstuur het formulier opnieuw.';
                    $status = 403;
                } else {
                    $errors = $form->errors($values);
                    $status = 422;
                    if ($errors === []) {
                        $events->add($values);
                        $_SESSION['notice'] = 'Je evenement staat in de agenda.';
                        session_write_close();
                        header('Location: ./', true, 303);
                        return;
                    }
                }
            }

            session_write_close();
            render('form', [
                'title' => 'Evenement plaatsen',
                'viewer' => $viewer,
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
