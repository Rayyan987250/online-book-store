<?php
/**
 * Sanitizer Helper
 * Provides static sanitization and escaping utilities.
 * Separated from Validator for single responsibility.
 */

class Sanitizer
{
    /**
     * Strip tags and trim whitespace from a string.
     *
     * @param string $value The input string to sanitize
     * @return string The sanitized string
     */
    public static function sanitizeString(string $value): string
    {
        return trim(strip_tags($value));
    }

    /**
     * Return a sanitized float, or 0.0 on failure.
     *
     * @param mixed $value The input value to sanitize
     * @return float The sanitized float value
     */
    public static function sanitizeFloat(mixed $value): float
    {
        $filtered = filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        return (float)($filtered ?: 0);
    }

    /**
     * Return a sanitized integer, or 0 on failure.
     *
     * @param mixed $value The input value to sanitize
     * @return int The sanitized integer value
     */
    public static function sanitizeInt(mixed $value): int
    {
        return (int)filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * Escape a value for safe HTML output.
     *
     * @param mixed $value The value to escape
     * @return string The escaped string safe for HTML output
     */
    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Limit string length and trim.
     *
     * @param string $value The input string
     * @param int $maxLength Maximum allowed length
     * @return string The truncated string
     */
    public static function limitLength(string $value, int $maxLength): string
    {
        return mb_substr(trim($value), 0, $maxLength);
    }
}
