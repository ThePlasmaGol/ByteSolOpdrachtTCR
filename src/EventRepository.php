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

    public function find(int $id): ?array
    {
        $query = $this->database->prepare('SELECT * FROM events WHERE id = :id');
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        return $query->fetch() ?: null;
    }

    public function add(array $event): void
    {
        $query = $this->database->prepare(
            'INSERT INTO events (title, event_date, location, description)
             VALUES (:title, :event_date, :location, :description)'
        );
        $query->execute($event);
    }

    public function delete(int $id): bool
    {
        $query = $this->database->prepare('DELETE FROM events WHERE id = :id');
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
        return $query->rowCount() === 1;
    }
}
