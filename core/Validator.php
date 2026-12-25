<?php
declare(strict_types=1);

final class Validator
{
    private array $errors = [];

    public function required(string $field, ?string $value, string $label): void
    {
        if (trim((string)$value) === '') {
            $this->errors[$field] = "{$label} is required.";
        }
    }

    public function email(string $field, ?string $value, string $label = 'Email'): void
    {
        $val = trim((string)$value);
        if ($val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} must be a valid email address.";
        }
    }

    public function phone(string $field, ?string $value, string $label = 'Phone'): void
    {
        $val = trim((string)$value);
        if ($val !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $val)) {
            $this->errors[$field] = "{$label} must be 7-20 valid phone characters.";
        }
    }

    public function positiveInt(string $field, mixed $value, string $label, int $min = 1, int $max = 1000): void
    {
        if (!is_numeric($value) || (int)$value != $value || (int)$value < $min || (int)$value > $max) {
            $this->errors[$field] = "{$label} must be an integer between {$min} and {$max}.";
        }
    }

    public function positiveDecimal(string $field, mixed $value, string $label, float $min = 0.01): void
    {
        if (!is_numeric($value) || (float)$value < $min) {
            $this->errors[$field] = "{$label} must be at least {$min}.";
        }
    }

    public function inList(string $field, ?string $value, array $allowed, string $label): void
    {
        if (!in_array((string)$value, $allowed, true)) {
            $this->errors[$field] = "Invalid value selected for {$label}.";
        }
    }

    public function date(string $field, ?string $value, string $label = 'Date'): void
    {
        $val = trim((string)$value);
        $d = DateTime::createFromFormat('Y-m-d', $val);
        if (!$d || $d->format('Y-m-d') !== $val) {
            $this->errors[$field] = "{$label} must be a valid date (YYYY-MM-DD).";
        }
    }

    public function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
