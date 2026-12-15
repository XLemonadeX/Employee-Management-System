
<?php

class Employee
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve all employees with department and position names
    public function getAllEmployees()
    {
        $sql = "SELECT
                    employees.*,
                    departments.department_name,
                    positions.position_name
                FROM employees
                LEFT JOIN departments
                    ON employees.department_id = departments.id
                LEFT JOIN positions
                    ON employees.position_id = positions.id
                ORDER BY employees.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Retrieve dashboard statistics
    public function getDashboardStats()
    {
        $sql = "SELECT
                    COUNT(*) AS total_employees,
                    COALESCE(SUM(status = 'active'), 0) AS active_employees,
                    COALESCE(SUM(status = 'inactive'), 0) AS inactive_employees,
                    COALESCE(SUM(status = 'archived'), 0) AS archived_employees
                FROM employees";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetch();
    }

    // Create employee
    public function createEmployee($data)
    {
        $sql = "INSERT INTO employees
                    (department_id, position_id, first_name, last_name,
                     email, phone, hire_date)
                VALUES
                    (:department_id, :position_id, :first_name, :last_name,
                     :email, :phone, :hire_date)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':department_id' => $data['department_id'] ?: null,
            ':position_id' => !empty($data['position_id']) ? $data['position_id'] : null,
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'] ?: null,
            ':hire_date' => $data['hire_date'] ?: null
        ]);
    }

    // Retrieve employee by ID
    public function getEmployeeById($id)
    {
        $sql = "SELECT * FROM employees WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Update employee
    public function updateEmployee($id, $data)
    {
        $sql = "UPDATE employees SET
                    department_id = :department_id,
                    position_id = :position_id,
                    first_name = :first_name,
                    last_name = :last_name,
                    email = :email,
                    phone = :phone,
                    hire_date = :hire_date,
                    status = :status
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':department_id' => $data['department_id'] ?: null,
            ':position_id' => !empty($data['position_id']) ? $data['position_id'] : null,
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'] ?: null,
            ':hire_date' => $data['hire_date'] ?: null,
            ':status' => $data['status'],
            ':id' => $id
        ]);
    }

    // Archive employee
    public function archiveEmployee($id)
    {
        $sql = "UPDATE employees
                SET status = 'archived'
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
