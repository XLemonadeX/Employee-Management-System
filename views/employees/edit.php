
<?php

$pageTitle = 'Edit Employee';
$currentPage = 'employees';

require __DIR__ . '/../layouts/header.php';

?>

<section class="content">

    <h1>Edit Employee Information</h1>

    <form action="index.php?page=update-employee" method="POST">

        <input type="hidden"
               name="id"
               value="<?= htmlspecialchars($employee['id']) ?>">

        <label>First Name</label><br>
        <input type="text"
               name="first_name"
               value="<?= htmlspecialchars($employee['first_name']) ?>"
               required>

        <br>

        <label>Last Name</label><br>
        <input type="text"
               name="last_name"
               value="<?= htmlspecialchars($employee['last_name']) ?>"
               required>

        <br>

        <label>Email</label><br>
        <input type="email"
               name="email"
               value="<?= htmlspecialchars($employee['email']) ?>"
               required>

        <br>

        <label>Phone</label><br>
        <input type="text"
               name="phone"
               value="<?= htmlspecialchars($employee['phone'] ?? '') ?>">

        <br>

        <label>Hire Date</label><br>
        <input type="date"
               name="hire_date"
               value="<?= htmlspecialchars($employee['hire_date'] ?? '') ?>">

        <br>

        <label>Department</label><br>

        <select name="department_id">

            <option value="">-- Unassigned --</option>

            <?php foreach ($departments as $department): ?>

                <option
                    value="<?= htmlspecialchars($department['id']) ?>"
                    <?= (string) $employee['department_id'] === (string) $department['id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($department['department_name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br>

        <label>Status</label><br>

        <select name="status" required>

            <option value="active"
                <?= $employee['status'] === 'active' ? 'selected' : '' ?>>
                Active
            </option>

            <option value="inactive"
                <?= $employee['status'] === 'inactive' ? 'selected' : '' ?>>
                Inactive
            </option>

        </select>

        <br>

        <button type="submit">Update Employee</button>

        <a href="index.php?page=employees" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
