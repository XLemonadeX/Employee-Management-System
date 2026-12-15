
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/EmployeeController.php';
require_once __DIR__ . '/controllers/DepartmentController.php';
require_once __DIR__ . '/controllers/PositionController.php';

$controller = new EmployeeController($pdo);
$departmentController = new DepartmentController($pdo);
$positionController = new PositionController($pdo);

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    // Dashboard
    case 'dashboard':
        $controller->dashboard();
        break;

    // Employee routes
    case 'employees':
        $controller->index();
        break;

    case 'add-employee':
        $controller->create();
        break;

    case 'store-employee':
        $controller->store();
        break;

    case 'edit-employee':
        $controller->edit();
        break;

    case 'update-employee':
        $controller->update();
        break;

    case 'archive-employee':
        $controller->archive();
        break;

    // Department routes
    case 'departments':
        $departmentController->index();
        break;

    case 'add-department':
        $departmentController->create();
        break;

    case 'store-department':
        $departmentController->store();
        break;

    case 'edit-department':
        $departmentController->edit();
        break;

    case 'update-department':
        $departmentController->update();
        break;

    case 'archive-department':
        $departmentController->archive();
        break;

    // Position routes
    case 'positions':
        $positionController->index();
        break;

    case 'add-position':
        $positionController->create();
        break;

    case 'store-position':
        $positionController->store();
        break;

    case 'edit-position':
        $positionController->edit();
        break;

    case 'update-position':
        $positionController->update();
        break;

    case 'archive-position':
        $positionController->archive();
        break;

    default:
        http_response_code(404);
        echo "Page not found.";
        break;
}
