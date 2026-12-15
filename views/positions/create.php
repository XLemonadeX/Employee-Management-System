
<div class="container-fluid">
    <div class="mb-4">
        <h2>Add Position</h2>
        <p class="text-muted">Create a new employee position.</p>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'required'): ?>
        <div class="alert alert-danger">
            Please enter a position name.
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="index.php?page=store-position" method="POST">

                <div class="mb-3">
                    <label for="position_name" class="form-label">
                        Position Name <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="position_name"
                        name="position_name"
                        placeholder="e.g. Software Developer"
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
                            <option value="<?= htmlspecialchars($department['id']) ?>">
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
                        placeholder="Describe the responsibilities of this position..."
                    ></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Save Position
                    </button>

                    <a href="index.php?page=positions" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
