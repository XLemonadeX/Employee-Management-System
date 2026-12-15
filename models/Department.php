
<?php

class Department
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve all departments
    public function getAllDepartments()
    {
        $sql = "SELECT * FROM departments ORDER BY department_name ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Add a department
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

    // Retrieve one department
    public function getDepartmentById($id)
    {
        $sql = "SELECT * FROM departments WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }
}
