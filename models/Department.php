
<?php

class Department
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Get active departments for employee dropdowns
    public function getAllDepartments()
    {
        $sql = "SELECT * FROM departments
                WHERE status = 'active'
                ORDER BY department_name ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Get all departments, including archived ones
    public function getAllDepartmentsIncludingArchived()
    {
        $sql = "SELECT * FROM departments
                ORDER BY department_name ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Create department
    public function createDepartment($data)
    {
        $sql = "INSERT INTO departments
                (department_name, description)
                VALUES
                (:department_name, :description)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':department_name' => $data['department_name'],
            ':description' => $data['description'] ?: null
        ]);
    }

    // Get department by ID
    public function getDepartmentById($id)
    {
        $sql = "SELECT * FROM departments WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Update department
    public function updateDepartment($id, $data)
    {
        $sql = "UPDATE departments
                SET department_name = :department_name,
                    description = :description
                WHERE id = :id
                AND status = 'active'";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':department_name' => $data['department_name'],
            ':description' => $data['description'] ?: null,
            ':id' => $id
        ]);
    }

    // Archive department
    public function archiveDepartment($id)
    {
        $sql = "UPDATE departments
                SET status = 'archived'
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
