<?php

declare(strict_types=1);

function escape(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatEventDate(string $date, string $pattern): string
{
    $formatter = new IntlDateFormatter('nl_NL', timezone: 'Europe/Amsterdam', pattern: $pattern);

    return $formatter->format(new DateTimeImmutable($date, new DateTimeZone('Europe/Amsterdam')));
}

function render(string $view, array $data = [], int $status = 200): void
{
    http_response_code($status);
    require dirname(__DIR__) . '/views/layout.php';
}
