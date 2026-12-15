
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Position Management</h2>
            <p class="text-muted">Manage employee positions in your organization.</p>
        </div>

        <a href="index.php?page=add-position" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Position
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php
                $messages = [
                    'created' => 'Position successfully created.',
                    'updated' => 'Position successfully updated.',
                    'archived' => 'Position successfully archived.'
                ];

                echo htmlspecialchars(
                    $messages[$_GET['success']] ?? 'Operation completed.'
                );
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Position Name</th>
                            <th>Department</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($positions)): ?>
                            <?php foreach ($positions as $position): ?>
                                <tr>
                                    <td><?= htmlspecialchars($position['id']) ?></td>

                                    <td>
                                        <?= htmlspecialchars($position['position_name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($position['department_name'] ?? 'Not assigned') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($position['description'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?php if ($position['status'] === 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Archived</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($position['status'] === 'active'): ?>
                                            <a
                                                href="index.php?page=edit-position&id=<?= urlencode($position['id']) ?>"
                                                class="btn btn-sm btn-warning"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="index.php?page=archive-position"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to archive this position?');"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= htmlspecialchars($position['id']) ?>"
                                                >

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Archive
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted">No actions</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No positions found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
