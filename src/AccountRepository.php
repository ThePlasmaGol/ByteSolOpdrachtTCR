<?php

declare(strict_types=1);

final class AccountRepository
{
    public function __construct(private PDO $database)
    {
    }

    public function find(int $id): ?array
    {
        $query = $this->database->prepare('SELECT id, username, role FROM accounts WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function authenticate(string $username, string $password): ?int
    {
        $query = $this->database->prepare('SELECT id, password_hash FROM accounts WHERE username = ?');
        $query->execute([trim($username)]);
        $account = $query->fetch();
        return $account && password_verify($password, $account['password_hash']) ? $account['id'] : null;
    }

    public function add(string $username, string $password, string $role): void
    {
        $query = $this->database->prepare('INSERT INTO accounts (username, password_hash, role) VALUES (?, ?, ?)');
        $query->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
    }
}
