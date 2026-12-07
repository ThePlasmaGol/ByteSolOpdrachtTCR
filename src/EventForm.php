<?php

declare(strict_types=1);

final class EventForm
{
    public const FIELDS = [
        'title' => ['label' => 'Titel', 'limit' => 100],
        'event_date' => ['label' => 'Datum', 'limit' => 10],
        'location' => ['label' => 'Locatie', 'limit' => 150],
        'description' => ['label' => 'Omschrijving', 'limit' => 2000],
    ];

    public function values(array $input): array
    {
        $values = [];
        foreach (self::FIELDS as $field => $rules) {
            $value = $input[$field] ?? null;
            $values[$field] = is_string($value) ? trim($value) : '';
        }

        return $values;
    }

    public function errors(array $values): array
    {
        $errors = [];
        foreach (self::FIELDS as $field => $rules) {
            $value = $values[$field];
            if ($value === '') {
                $errors[$field] = 'Vul dit veld in.';
            } elseif (!mb_check_encoding($value, 'UTF-8') || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)) {
                $errors[$field] = 'Verwijder onleesbare tekens.';
            } elseif ($field === 'event_date' && !$this->isDate($value)) {
                $errors[$field] = 'Vul een geldige datum in.';
            } elseif (mb_strlen($value, 'UTF-8') > $rules['limit']) {
                $errors[$field] = 'Gebruik maximaal ' . $rules['limit'] . ' tekens.';
            }
        }

        return $errors;
    }

    private function isDate(string $value): bool
    {
        if (preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $value, $parts) !== 1) {
            return false;
        }

        return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }
}
