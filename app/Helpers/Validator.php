<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Sunucu tarafı form doğrulayıcı.
 * Kullanım: Validator::make($_POST, ['email' => 'required|email|max:190'])
 */
final class Validator
{
    private array $errors = [];

    private function __construct(
        private array $data,
        private array $rules,
        private array $messages = []
    ) {
        $this->run();
    }

    public static function make(array $data, array $rules, array $messages = []): self
    {
        return new self($data, $rules, $messages);
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function passes(): bool
    {
        return !$this->fails();
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors[array_key_first($this->errors)] ?? null;
    }

    public function validated(): array
    {
        $fields = [];
        foreach (array_keys($this->rules) as $field) {
            if (array_key_exists($field, $this->data)) {
                $fields[$field] = is_string($this->data[$field]) ? trim($this->data[$field]) : $this->data[$field];
            }
        }
        return $fields;
    }

    private function run(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $value = $this->data[$field] ?? null;
            $rules = explode('|', $ruleString);

            foreach ($rules as $rule) {
                [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, null);

                // "required" hariç boş değerler diğer kurallarda atlanır.
                if ($name !== 'required' && ($value === null || $value === '')) {
                    continue;
                }

                $valid = match ($name) {
                    'required' => $value !== null && trim((string) $value) !== '',
                    'email' => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
                    'phone' => (bool) preg_match('/^[0-9+\s()-]{7,25}$/', (string) $value),
                    'numeric' => is_numeric($value),
                    'integer' => filter_var($value, FILTER_VALIDATE_INT) !== false,
                    'min' => mb_strlen((string) $value) >= (int) $parameter,
                    'max' => mb_strlen((string) $value) <= (int) $parameter,
                    'length' => mb_strlen((string) $value) === (int) $parameter,
                    'date' => $this->isDate((string) $value),
                    // Saatler HH:MM veya HH:MM:00 (örn. müsait saat butonları) olabilir.
                    'time' => (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d(:00)?$/', (string) $value),
                    'in' => in_array((string) $value, explode(',', (string) $parameter), true),
                    'confirmed' => (string) $value === (string) ($this->data[$field . '_confirmation'] ?? ''),
                    'match' => (string) $value === (string) ($this->data[(string) $parameter] ?? ''),
                    'unique' => $this->isUnique((string) $parameter, (string) $value, $field),
                    'regex' => (bool) preg_match((string) $parameter, (string) $value),
                    default => true,
                };

                if (!$valid) {
                    $this->errors[$field] = $this->message($field, $name, $parameter);
                    break;
                }
            }
        }
    }

    private function isDate(string $value): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $parsed !== false && $parsed->format('Y-m-d') === $value;
    }

    /**
     * unique:tablo,sutun[,hariç_id]
     */
    private function isUnique(string $parameter, string $value, string $field): bool
    {
        $parts = explode(',', $parameter);
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $parts[0] ?? '');
        $column = preg_replace('/[^a-zA-Z0-9_]/', '', $parts[1] ?? '');
        if (!$table || !$column) {
            return true;
        }

        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = :value";
        $bind = ['value' => $value];
        if (isset($parts[2]) && $parts[2] !== '') {
            $sql .= ' AND id <> :exclude';
            $bind['exclude'] = (int) $parts[2];
        }

        return Database::count($sql, $bind) === 0;
    }

    private function message(string $field, string $rule, ?string $parameter): string
    {
        $key = $field . '.' . $rule;
        if (isset($this->messages[$key])) {
            return $this->messages[$key];
        }
        if (isset($this->messages[$field])) {
            return $this->messages[$field];
        }

        $labels = [
            'required' => 'Bu alan zorunludur.',
            'email' => 'Geçerli bir e-posta adresi girin.',
            'phone' => 'Geçerli bir telefon numarası girin.',
            'numeric' => 'Bu alan sayısal olmalıdır.',
            'integer' => 'Bu alan tam sayı olmalıdır.',
            'min' => "En az {$parameter} karakter girin.",
            'max' => "En fazla {$parameter} karakter girin.",
            'length' => "Tam {$parameter} karakter girin.",
            'date' => 'Geçerli bir tarih seçin.',
            'time' => 'Geçerli bir saat seçin.',
            'in' => 'Geçersiz bir seçim yaptınız.',
            'confirmed' => 'Doğrulama alanları eşleşmiyor.',
            'match' => 'Alanlar eşleşmiyor.',
            'unique' => 'Bu değer zaten kullanılıyor.',
            'regex' => 'Geçersiz bir format girdiniz.',
        ];

        return $labels[$rule] ?? 'Bu alan geçersiz.';
    }
}
