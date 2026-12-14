
<?php

require_once __DIR__ . '/../models/Employee.php';

class EmployeeController
{
    private $employee;

    public function __construct($pdo)
    {
        $this->employee = new Employee($pdo);
    }

    // Display all employees
    public function index()
    {
        $employees = $this->employee->getAllEmployees();

        require __DIR__ . '/../views/employees/index.php';
    }

    // Display registration form
    public function create()
    {
        require __DIR__ . '/../views/employees/create.php';
    }

    // Save new employee
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'hire_date' => $_POST['hire_date'] ?? ''
        ];

        if (
            $data['first_name'] === '' ||
            $data['last_name'] === '' ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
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

        $data = [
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
            !in_array($data['status'], ['active', 'inactive'], true)
        ) {
            die('Invalid employee information.');
        }

        $this->employee->updateEmployee($id, $data);

        header('Location: index.php?page=employees');
        exit;
    }
}
