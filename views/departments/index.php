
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
                <th>Status</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($departments)): ?>

                <tr>
                    <td colspan="6">No departments found.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($departments as $department): ?>

                    <tr>

                        <td><?= htmlspecialchars($department['id']) ?></td>

                        <td><?= htmlspecialchars($department['department_name']) ?></td>

                        <td><?= htmlspecialchars($department['description'] ?? '') ?></td>

                        <td><?= htmlspecialchars(ucfirst($department['status'])) ?></td>

                        <td><?= htmlspecialchars($department['created_at']) ?></td>

                        <td>

                            <?php if ($department['status'] === 'active'): ?>

                                <div class="actions">

                                    <a class="btn"
                                       href="index.php?page=edit-department&id=<?= urlencode($department['id']) ?>">
                                        Edit
                                    </a>

                                    <form action="index.php?page=archive-department"
                                          method="POST"
                                          onsubmit="return confirm('Archive this department?');">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= htmlspecialchars($department['id']) ?>">

                                        <button type="submit" class="btn-danger">
                                            Archive
                                        </button>

                                    </form>

                                </div>

                            <?php else: ?>

                                Archived

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
