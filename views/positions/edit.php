
<div class="container-fluid">
    <div class="mb-4">
        <h2>Edit Position</h2>
        <p class="text-muted">Update the position information.</p>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'required'): ?>
        <div class="alert alert-danger">
            Please enter a position name.
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="index.php?page=update-position" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($position['id']) ?>"
                >

                <div class="mb-3">
                    <label for="position_name" class="form-label">
                        Position Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="position_name"
                        name="position_name"
                        value="<?= htmlspecialchars($position['position_name']) ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="department_id" class="form-label">
                        Department
                    </label>

                    <select
                        class="form-select"
                        id="department_id"
                        name="department_id"
                    >
                        <option value="">No department assigned</option>

                        <?php foreach ($departments as $department): ?>
                            <option
                                value="<?= htmlspecialchars($department['id']) ?>"
                                <?= ($position['department_id'] == $department['id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($department['department_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">
                        Description
                    </label>

                    <textarea
                        class="form-control"
                        id="description"
                        name="description"
                        rows="4"
                    ><?= htmlspecialchars($position['description'] ?? '') ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Update Position
                    </button>

                    <a href="index.php?page=positions" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
