
<?php

$pageTitle = 'Department Management';
$currentPage = 'departments';

require __DIR__ . '/../layouts/header.php';

?>

<section class="content">

    <h1>Department List</h1>

    <a href="index.php?page=add-department" class="btn">
        + Add Department
    </a>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Department Name</th>
                <th>Description</th>
                <th>Date Created</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($departments)): ?>

                <tr>
                    <td colspan="4">No departments found.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($departments as $department): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($department['id']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($department['department_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($department['description'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($department['created_at']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
