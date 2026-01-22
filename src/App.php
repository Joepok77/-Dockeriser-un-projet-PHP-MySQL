<?php
/**
 * Application principale - Bootstrap
 */

session_start();

// Définir le chemin racine
define('ROOT_PATH', dirname(__DIR__));

// Charger la config
require_once __DIR__ . '/config/config.php';

// Charger les composants
require_once ROOT_PATH . '/database/Database.php';
require_once __DIR__ . '/Model/Task.php';
require_once __DIR__ . '/Controller/TaskController.php';

// Router simple
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

$controller = new TaskController();

// Dispatch des routes
switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit($id);
        break;
    case 'update':
        $controller->update($id);
        break;
    case 'delete':
        $controller->delete($id);
        break;
    case 'toggle':
        $controller->toggle($id);
        break;
    default:
        $controller->index();
        break;
}
