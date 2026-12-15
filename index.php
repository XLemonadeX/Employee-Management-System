
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/EmployeeController.php';
require_once __DIR__ . '/controllers/DepartmentController.php';

$controller = new EmployeeController($pdo);
$departmentController = new DepartmentController($pdo);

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

    default:
        http_response_code(404);
        echo "Page not found.";
        break;
}
