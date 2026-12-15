
<?php

$pageTitle = 'Employee Management';
$currentPage = 'employees';

require __DIR__ . '/../layouts/header.php';

?>

<section class="content">

    <h1>Employee List</h1>

    <a href="index.php?page=add-employee" class="btn">
        + Add Employee
    </a>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Phone</th>
                <th>Hire Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($employees)): ?>

                <tr>
                    <td colspan="9">No employees found.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($employees as $employee): ?>

                    <tr>

                        <td><?= htmlspecialchars($employee['id']) ?></td>
                        <td><?= htmlspecialchars($employee['first_name']) ?></td>
                        <td><?= htmlspecialchars($employee['last_name']) ?></td>
                        <td><?= htmlspecialchars($employee['email']) ?></td>

                        <td>
                            <?= htmlspecialchars($employee['department_name'] ?? 'Unassigned') ?>
                        </td>

                        <td><?= htmlspecialchars($employee['phone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($employee['hire_date'] ?? '') ?></td>
                        <td><?= htmlspecialchars($employee['status']) ?></td>

                        <td>
                            <div class="actions">

                                <?php if ($employee['status'] !== 'archived'): ?>

                                    <a class="btn"
                                       href="index.php?page=edit-employee&id=<?= urlencode($employee['id']) ?>">
                                        Edit
                                    </a>

                                    <form action="index.php?page=archive-employee"
                                          method="POST"
                                          onsubmit="return confirm('Archive this employee?');">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= htmlspecialchars($employee['id']) ?>">

                                        <button type="submit" class="btn-danger">
                                            Archive
                                        </button>

                                    </form>

                                <?php else: ?>

                                    Archived

                                <?php endif; ?>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
