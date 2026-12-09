<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/src/bootstrap.php';

[$script, $username, $role] = array_pad($argv, 3, '');
if (preg_match('/\A[a-zA-Z0-9._-]{3,40}\z/', $username) !== 1 || !in_array($role, ['member', 'admin'], true)) {
    fwrite(STDERR, "Gebruik: php scripts/create-account.php gebruikersnaam member|admin\n");
    exit(1);
}

$password = rtrim(fgets(STDIN) ?: '', "\r\n");
if (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
    fwrite(STDERR, "Geef via stdin een wachtwoord van 12 tot 72 bytes zonder nultekens op.\n");
    exit(1);
}

try {
    (new AccountRepository(openDatabase()))->add($username, $password, $role);
    echo "Account aangemaakt.\n";
} catch (PDOException $error) {
    if ($error->getCode() !== '23000') {
        throw $error;
    }
    fwrite(STDERR, "Deze gebruikersnaam bestaat al.\n");
    exit(1);
}
