<?php

declare(strict_types=1);

final class EventRepository
{
    public function __construct(private PDO $database)
    {
    }

    public function all(): array
    {
        return $this->database
            ->query('SELECT * FROM events ORDER BY event_date, id')
            ->fetchAll();
    }

}
