
<?php

class Employee
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve all employees
    public function getAllEmployees()
    {
        $sql = "SELECT * FROM employees ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Insert a new employee
    public function createEmployee($data)
    {
        $sql = "INSERT INTO employees
                (first_name, last_name, email, phone, hire_date)
                VALUES
                (:first_name, :last_name, :email, :phone, :hire_date)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'] ?: null,
            ':hire_date' => $data['hire_date'] ?: null
        ]);
    }

    // Retrieve one employee
    public function getEmployeeById($id)
    {
        $sql = "SELECT * FROM employees WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Update employee information
    public function updateEmployee($id, $data)
    {
        $sql = "UPDATE employees SET
                    first_name = :first_name,
                    last_name = :last_name,
                    email = :email,
                    phone = :phone,
                    hire_date = :hire_date,
                    status = :status
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'] ?: null,
            ':hire_date' => $data['hire_date'] ?: null,
            ':status' => $data['status'],
            ':id' => $id
        ]);
    }
}
