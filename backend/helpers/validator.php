<?php
/**
 * Validator Helper
 * Provides reusable validation utilities.
 * All methods are instance-based for fluent chaining.
 * Use Sanitizer class for sanitization operations.
 */

class Validator
{
    private array $errors = [];

    // ─── Core API ─────────────────────────────────────────────────────────────

    /**
     * Add a validation error for a given field.
     *
     * @param string $field The field name
     * @param string $message The error message
     * @return void
     */
    public function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    /**
     * Returns true when there are no validation errors.
     *
     * @return bool
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Returns true when there are validation errors.
     *
     * @return bool
     */
    public function fails(): bool
    {
        return !$this->passes();
    }

    /**
     * Return all errors.
     *
     * @return array<string, string[]>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Alias for passes().
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return $this->passes();
    }

    /**
     * Return all error messages as a flat array.
     *
     * @return array<int, string>
     */
    public function getErrors(): array
    {
        $flat = [];
        foreach ($this->errors as $fieldErrors) {
            $flat = array_merge($flat, $fieldErrors);
        }
        return $flat;
    }

    /**
     * Return the first error message for a given field, or null.
     *
     * @param string $field The field name
     * @return string|null
     */
    public function first(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    // ─── Field Validators ─────────────────────────────────────────────────────

    /**
     * Fail if value is empty (after trimming).
     *
     * @param string $field The field name
     * @param mixed $value The value to validate
     * @param string $label Optional human-readable label
     * @return static
     */
    public function required(string $field, mixed $value, string $label = ''): static
    {
        $label = $label ?: ucfirst($field);
        if (trim((string)$value) === '') {
            $this->addError($field, "{$label} is required.");
        }
        return $this;
    }

    /**
     * Fail if string length is below $min or above $max.
     *
     * @param string $field The field name
     * @param string $value The value to validate
     * @param int $min Minimum length
     * @param int $max Maximum length
     * @param string $label Optional human-readable label
     * @return static
     */
    public function length(string $field, string $value, int $min, int $max, string $label = ''): static
    {
        $label = $label ?: ucfirst($field);
        $len   = mb_strlen(trim($value));
        if ($len < $min) {
            $this->addError($field, "{$label} must be at least {$min} characters.");
        } elseif ($len > $max) {
            $this->addError($field, "{$label} must not exceed {$max} characters.");
        }
        return $this;
    }

    /**
     * Fail if value is not a valid positive number.
     *
     * @param string $field The field name
     * @param mixed $value The value to validate
     * @param string $label Optional human-readable label
     * @return static
     */
    public function positiveNumber(string $field, mixed $value, string $label = ''): static
    {
        $label = $label ?: ucfirst($field);
        if (!is_numeric($value) || (float)$value <= 0) {
            $this->addError($field, "{$label} must be a positive number.");
        }
        return $this;
    }

    /**
     * Fail if value is not a positive integer.
     *
     * @param string $field The field name
     * @param mixed $value The value to validate
     * @param string $label Optional human-readable label
     * @return static
     */
    public function positiveInt(string $field, mixed $value, string $label = ''): static
    {
        $label = $label ?: ucfirst($field);
        if (filter_var($value, FILTER_VALIDATE_INT) === false || (int)$value <= 0) {
            $this->addError($field, "{$label} must be a whole number greater than zero.");
        }
        return $this;
    }

    /**
     * Fail if the uploaded file does not pass image validation.
     * Checks MIME type against allowed list and enforces max size.
     *
     * @param string $field The field name
     * @param array $file The $_FILES array for this field
     * @param array $allowedTypes Array of allowed MIME types
     * @param int $maxBytes Maximum file size in bytes
     * @return static
     */
    public function image(string $field, array $file, array $allowedTypes, int $maxBytes): static
    {
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            // Image is optional — callers must call required() separately if needed.
            return $this;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->addError($field, 'File upload failed (error code ' . $file['error'] . ').');
            return $this;
        }

        // Detect real MIME type from file content, not the browser-supplied value.
        $realType = mime_content_type($file['tmp_name']);
        if (!in_array($realType, $allowedTypes, true)) {
            $this->addError($field, 'Only JPEG, PNG, and WebP images are allowed.');
        }

        if ($file['size'] > $maxBytes) {
            $mb = number_format($maxBytes / 1024 / 1024, 0);
            $this->addError($field, "Image must not exceed {$mb} MB.");
        }

        return $this;
    }
}