<?php
/**
 * Configuration de l'application
 */

define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_PORT', $_ENV['DB_PORT'] ?? '3306');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'taskmanager');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASSWORD'] ?? '');

define('APP_NAME', 'TaskManager');
define('APP_DEBUG', true);

// Base URL pour les liens (ajuster selon l'environnement)
define('BASE_URL', $_ENV['BASE_URL'] ?? '/public/');
