
<?php

require_once __DIR__ . '/../models/Department.php';

class DepartmentController
{
    private $department;

    public function __construct($pdo)
    {
        $this->department = new Department($pdo);
    }

    // Display departments
    public function index()
    {
        $departments = $this->department->getAllDepartments();

        require __DIR__ . '/../views/departments/index.php';
    }

    // Display department registration form
    public function create()
    {
        require __DIR__ . '/../views/departments/create.php';
    }

    // Store department
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=departments');
            exit;
        }

        $data = [
            'department_name' => trim($_POST['department_name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        if ($data['department_name'] === '') {
            die('Department name is required.');
        }

        try {
            $this->department->createDepartment($data);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('This department already exists.');
            }

            error_log($e->getMessage());
            die('Unable to save department.');
        }

        header('Location: index.php?page=departments');
        exit;
    }
}
