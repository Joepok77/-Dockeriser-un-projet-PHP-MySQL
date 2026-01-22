<?php
/**
 * Connexion à la base de données (Singleton)
 */

class Database
{
    private static ?PDO $instance = null;
    private static ?string $error = null;

    public static function getConnection(): ?PDO
    {
        if (self::$instance === null) {
            try {
                $dsn = sprintf(
                    "mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4",
                    DB_HOST, DB_PORT, DB_NAME
                );
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                self::$error = $e->getMessage();
                return null;
            }
        }
        return self::$instance;
    }

    public static function getError(): ?string
    {
        return self::$error;
    }
}
