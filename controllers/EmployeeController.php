
<?php

require_once __DIR__ . '/../models/Employee.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/Position.php';

class EmployeeController
{
    private $employee;
    private $department;
    private $position;

    public function __construct($pdo)
    {
        $this->employee = new Employee($pdo);
        $this->department = new Department($pdo);
        $this->position = new Position($pdo);
    }

    // Dashboard
    public function dashboard()
    {
        $stats = $this->employee->getDashboardStats();

        require __DIR__ . '/../views/dashboard/index.php';
    }

    // Display employees
    public function index()
    {
        $employees = $this->employee->getAllEmployees();

        require __DIR__ . '/../views/employees/index.php';
    }

    // Display registration form
    public function create()
    {
        $departments = $this->department->getAllDepartments();
        $positions = $this->position->getActivePositions();

        require __DIR__ . '/../views/employees/create.php';
    }

    // Save employee
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=employees');
            exit;
        }

        $departmentId = $_POST['department_id'] ?? '';
        $positionId = $_POST['position_id'] ?? '';

        $data = [
            'department_id' => $departmentId === '' ? null : filter_var($departmentId, FILTER_VALIDATE_INT),
            'position_id' => $positionId === '' ? null : filter_var($positionId, FILTER_VALIDATE_INT),
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'hire_date' => $_POST['hire_date'] ?? ''
        ];

        if (
            $data['first_name'] === '' ||
            $data['last_name'] === '' ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            ($departmentId !== '' && !$data['department_id']) ||
            ($positionId !== '' && !$data['position_id'])
        ) {
            die('Invalid employee information.');
        }

        $this->employee->createEmployee($data);

        header('Location: index.php?page=employees');
        exit;
    }

    // Display edit form
    public function edit()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            die('Invalid employee ID.');
        }

        $employee = $this->employee->getEmployeeById($id);

        if (!$employee) {
            http_response_code(404);
            die('Employee not found.');
        }

        $departments = $this->department->getAllDepartments();
        $positions = $this->position->getActivePositions();

        require __DIR__ . '/../views/employees/edit.php';
    }

    // Update employee
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=employees');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            die('Invalid employee ID.');
        }

        $departmentId = $_POST['department_id'] ?? '';
        $positionId = $_POST['position_id'] ?? '';

        $data = [
            'department_id' => $departmentId === '' ? null : filter_var($departmentId, FILTER_VALIDATE_INT),
            'position_id' => $positionId === '' ? null : filter_var($positionId, FILTER_VALIDATE_INT),
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'hire_date' => $_POST['hire_date'] ?? '',
            'status' => $_POST['status'] ?? ''
        ];

        if (
            $data['first_name'] === '' ||
            $data['last_name'] === '' ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            !in_array($data['status'], ['active', 'inactive'], true) ||
            ($departmentId !== '' && !$data['department_id']) ||
            ($positionId !== '' && !$data['position_id'])
        ) {
            die('Invalid employee information.');
        }

        $this->employee->updateEmployee($id, $data);

        header('Location: index.php?page=employees');
        exit;
    }

    // Archive employee
    public function archive()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=employees');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400);
            die('Invalid employee ID.');
        }

        $employee = $this->employee->getEmployeeById($id);

        if (!$employee) {
            http_response_code(404);
            die('Employee not found.');
        }

        $this->employee->archiveEmployee($id);

        header('Location: index.php?page=employees');
        exit;
    }
}
