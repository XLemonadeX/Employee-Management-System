
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/EmployeeController.php';

$controller = new EmployeeController($pdo);

$page = $_GET['page'] ?? 'employees';

switch ($page) {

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

    default:
        http_response_code(404);
        echo "Page not found.";
        break;
}
