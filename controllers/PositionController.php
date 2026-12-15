
<?php

require_once __DIR__ . '/../models/Position.php';
require_once __DIR__ . '/../models/Department.php';

class PositionController
{
    private $db;
    private $position;
    private $department;

    public function __construct($db)
    {
        $this->db = $db;
        $this->position = new Position($db);
        $this->department = new Department($db);
    }

    public function index()
    {
        $positions = $this->position->getAllPositions();

        require_once __DIR__ . '/../views/positions/index.php';
    }

    public function create()
    {
        $departments = $this->department->getAllDepartments();

        require_once __DIR__ . '/../views/positions/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=positions');
            exit;
        }

        $data = [
            'position_name' => trim($_POST['position_name'] ?? ''),
            'department_id' => $_POST['department_id'] ?? null,
            'description' => trim($_POST['description'] ?? '')
        ];

        if ($data['position_name'] === '') {
            header('Location: index.php?page=add-position&error=required');
            exit;
        }

        $this->position->createPosition($data);

        header('Location: index.php?page=positions&success=created');
        exit;
    }

    public function edit()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: index.php?page=positions');
            exit;
        }

        $position = $this->position->getPositionById($id);

        if (!$position) {
            header('Location: index.php?page=positions');
            exit;
        }

        $departments = $this->department->getAllDepartments();

        require_once __DIR__ . '/../views/positions/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=positions');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: index.php?page=positions');
            exit;
        }

        $data = [
            'position_name' => trim($_POST['position_name'] ?? ''),
            'department_id' => $_POST['department_id'] ?? null,
            'description' => trim($_POST['description'] ?? '')
        ];

        if ($data['position_name'] === '') {
            header("Location: index.php?page=edit-position&id={$id}&error=required");
            exit;
        }

        $this->position->updatePosition($id, $data);

        header('Location: index.php?page=positions&success=updated');
        exit;
    }

    public function archive()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=positions');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->position->archivePosition($id);
        }

        header('Location: index.php?page=positions&success=archived');
        exit;
    }
}
