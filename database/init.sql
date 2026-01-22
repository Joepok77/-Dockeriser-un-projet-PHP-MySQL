-- TaskManager Database Schema
-- MySQL 8.0+

CREATE DATABASE IF NOT EXISTS taskmanager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE taskmanager;

-- Tasks table
CREATE TABLE IF NOT EXISTS tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_status (status),
    INDEX idx_priority (priority),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data for testing
INSERT INTO tasks (title, description, status, priority) VALUES
    ('Configurer Docker', 'Créer le docker-compose.yml et les Dockerfiles nécessaires', 'completed', 'high'),
    ('Tester l''application', 'Vérifier toutes les fonctionnalités CRUD', 'in_progress', 'high'),
    ('Rédiger le README', 'Documenter les commandes et la structure du projet', 'pending', 'medium'),
    ('Ajouter phpMyAdmin', 'Configurer un service optionnel pour administrer la base', 'pending', 'low'),
    ('Optimiser les performances', 'Ajouter du cache et optimiser les requêtes SQL', 'pending', 'low');
