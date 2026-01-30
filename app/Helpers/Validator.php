<?php

namespace App\Helpers;

/**
 * Form Validation Helper
 */
class Validator
{

    private array $errors = [];
    private array $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Validate required field
     * @param string $field
     * @param string|null $message
     * @return self
     */
    public function required(string $field, ?string $message = null): self
    {
        if (!isset($this->data[$field]) || trim($this->data[$field]) === '') {
            $this->errors[$field] = $message ?? ucfirst($field) . ' is required';
        }
        return $this;
    }

    /**
     * Validate email format
     * @param string $field
     * @param string|null $message
     * @return self
     */
    public function email(string $field, ?string $message = null): self
    {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?? 'Invalid email format';
        }
        return $this;
    }

    /**
     * Validate minimum length
     * @param string $field
     * @param int $length
     * @param string|null $message
     * @return self
     */
    public function min(string $field, int $length, ?string $message = null): self
    {
        if (isset($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[$field] = $message ?? ucfirst($field) . " must be at least $length characters";
        }
        return $this;
    }

    /**
     * Validate maximum length
     * @param string $field
     * @param int $length
     * @param string|null $message
     * @return self
     */
    public function max(string $field, int $length, ?string $message = null): self
    {
        if (isset($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->errors[$field] = $message ?? ucfirst($field) . " must not exceed $length characters";
        }
        return $this;
    }

    /**
     * Validate field matches another field
     * @param string $field
     * @param string $matchField
     * @param string|null $message
     * @return self
     */
    public function matches(string $field, string $matchField, ?string $message = null): self
    {
        if (isset($this->data[$field]) && $this->data[$field] !== ($this->data[$matchField] ?? '')) {
            $this->errors[$field] = $message ?? ucfirst($field) . ' does not match';
        }
        return $this;
    }

    /**
     * Validate numeric value
     * @param string $field
     * @param string|null $message
     * @return self
     */
    public function numeric(string $field, ?string $message = null): self
    {
        if (isset($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = $message ?? ucfirst($field) . ' must be a number';
        }
        return $this;
    }

    /**
     * Validate minimum value
     * @param string $field
     * @param float $min
     * @param string|null $message
     * @return self
     */
    public function minValue(string $field, float $min, ?string $message = null): self
    {
        if (isset($this->data[$field]) && (float)$this->data[$field] < $min) {
            $this->errors[$field] = $message ?? ucfirst($field) . " must be at least $min";
        }
        return $this;
    }

    /**
     * Validate unique in database
     * @param string $field
     * @param string $table
     * @param string $column
     * @param int|null $exceptId
     * @param string|null $message
     * @return self
     */
    public function unique(string $field, string $table, string $column, ?int $exceptId = null, ?string $message = null): self
    {
        if (isset($this->data[$field])) {
            $sql = "SELECT id FROM $table WHERE $column = ?";
            $params = [$this->data[$field]];

            if ($exceptId !== null) {
                $sql .= " AND id != ?";
                $params[] = $exceptId;
            }

            $sql .= " LIMIT 1";

            if (fetchOne($sql, $params)) {
                $this->errors[$field] = $message ?? ucfirst($field) . ' already exists';
            }
        }
        return $this;
    }

    /**
     * Check if validation passed
     * @return bool
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Check if validation failed
     * @return bool
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Get all errors
     * @return array
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Get first error
     * @return string|null
     */
    public function firstError(): ?string
    {
        return !empty($this->errors) ? reset($this->errors) : null;
    }

    /**
     * Get error for specific field
     * @param string $field
     * @return string|null
     */
    public function error(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }
}
