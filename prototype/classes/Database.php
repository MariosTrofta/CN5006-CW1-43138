<?php

require_once __DIR__ . '/../config/config.php';

/**
 * Κλάση διαχείρισης της σύνδεσης με τη βάση δεδομένων (PDO).
 */
class Database
{
    private static ?PDO $connection = null;

    /**
     * Επιστρέφει ενεργή σύνδεση PDO με τη βάση δεδομένων.
     *
     * @return PDO
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                die('Σφάλμα σύνδεσης με τη βάση δεδομένων.');
            }
        }

        return self::$connection;
    }
}