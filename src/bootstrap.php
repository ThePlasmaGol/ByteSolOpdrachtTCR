<?php

declare(strict_types=1);

require_once __DIR__ . '/EventRepository.php';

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
