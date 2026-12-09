<?php

declare(strict_types=1);

require_once __DIR__ . '/EventRepository.php';
require_once __DIR__ . '/EventForm.php';
require_once __DIR__ . '/AccountRepository.php';

function databasePath(): string
{
    return getenv('AGENDA_DB_PATH') ?: dirname(__DIR__) . '/data/events.sqlite';
}

function ensureDirectory(string $directory): void
{
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('De opslagmap is niet schrijfbaar.');
    }
}

function startSession(): void
{
    $directory = dirname(databasePath()) . '/sessions';
    ensureDirectory($directory);

    $started = session_start([
        'save_path' => $directory,
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => ($_SERVER['HTTPS'] ?? 'off') === 'on',
    ]);

    if (!$started) {
        throw new RuntimeException('De sessie kon niet worden gestart.');
    }
}

function csrfMatches(mixed $submittedToken): bool
{
    return is_string($submittedToken) && hash_equals($_SESSION['csrf'], $submittedToken);
}

function openDatabase(): PDO
{
    $path = databasePath();
    ensureDirectory(dirname($path));

    $database = new PDO('sqlite:' . $path, options: [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);

    $schema = dirname(__DIR__) . '/database/schema.sql';
    $database->exec(file_get_contents($schema));

    return $database;
}
