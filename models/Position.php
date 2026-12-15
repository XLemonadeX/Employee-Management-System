
<?php

class Position
{
    private $conn;
    private $table = "positions";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all positions, including archived positions
    public function getAllPositions()
    {
        $sql = "SELECT
                    p.id,
                    p.position_name,
                    p.department_id,
                    p.description,
                    p.status,
                    p.created_at,
                    d.department_name
                FROM {$this->table} p
                LEFT JOIN departments d
                    ON p.department_id = d.id
                ORDER BY p.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get active positions for dropdowns
    public function getActivePositions()
    {
        $sql = "SELECT
                    p.id,
                    p.position_name,
                    p.department_id,
                    d.department_name
                FROM {$this->table} p
                LEFT JOIN departments d
                    ON p.department_id = d.id
                WHERE p.status = 'active'
                ORDER BY p.position_name ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get one position
    public function getPositionById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create position
    public function createPosition($data)
    {
        $sql = "INSERT INTO {$this->table}
                    (position_name, department_id, description)
                VALUES
                    (:position_name, :department_id, :description)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':position_name' => $data['position_name'],
            ':department_id' => $data['department_id'] ?: null,
            ':description' => $data['description']
        ]);
    }

    // Update position
    public function updatePosition($id, $data)
    {
        $sql = "UPDATE {$this->table}
                SET position_name = :position_name,
                    department_id = :department_id,
                    description = :description
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':position_name' => $data['position_name'],
            ':department_id' => $data['department_id'] ?: null,
            ':description' => $data['description'],
            ':id' => $id
        ]);
    }

    // Archive position
    public function archivePosition($id)
    {
        $sql = "UPDATE {$this->table}
                SET status = 'archived'
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
