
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
        $departments = $this->department
            ->getAllDepartmentsIncludingArchived();

        require __DIR__ . '/../views/departments/index.php';
    }

    // Display registration form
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
                die('This department name already exists.');
            }

            error_log($e->getMessage());
            die('Unable to save department.');
        }

        header('Location: index.php?page=departments');
        exit;
    }

    // Display edit form
    public function edit()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            die('Invalid department ID.');
        }

        $department = $this->department->getDepartmentById($id);

        if (!$department || $department['status'] !== 'active') {
            die('Department not found or archived.');
        }

        require __DIR__ . '/../views/departments/edit.php';
    }

    // Update department
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=departments');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            die('Invalid department ID.');
        }

        $data = [
            'department_name' => trim($_POST['department_name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        if ($data['department_name'] === '') {
            die('Department name is required.');
        }

        try {
            $this->department->updateDepartment($id, $data);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                die('This department name already exists.');
            }

            error_log($e->getMessage());
            die('Unable to update department.');
        }

        header('Location: index.php?page=departments');
        exit;
    }

    // Archive department
    public function archive()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=departments');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            die('Invalid department ID.');
        }

        $department = $this->department->getDepartmentById($id);

        if (!$department) {
            die('Department not found.');
        }

        $this->department->archiveDepartment($id);

        header('Location: index.php?page=departments');
        exit;
    }
}
