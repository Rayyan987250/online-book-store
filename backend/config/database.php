<?php
/**
 * Database Connection
 * Returns a singleton PDO instance.
 * All queries must go through this — never create raw mysqli connections.
 */

require_once __DIR__ . '/config.php';

class Database
{
    private static ?PDO $instance = null;

    /**
     * Get (or create) the shared PDO connection.
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,   // use real prepared statements
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Log full error server-side; show nothing sensitive to the user.
                error_log('[DB] Connection failed: ' . $e->getMessage());
                http_response_code(500);
                die('A database error occurred. Please try again later.');
            }
        }

        return self::$instance;
    }

    // Prevent direct instantiation and cloning.
    private function __construct() {}
    private function __clone()    {}
}