<?php
// Front controller: every request enters the application through this file.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/controllers/StudentController.php';

$controller = new StudentController($pdo);
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break; 
    case 'delete':
        $controller->delete();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}
