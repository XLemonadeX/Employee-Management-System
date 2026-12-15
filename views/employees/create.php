
<?php

$pageTitle = 'Add Employee';
$currentPage = 'employees';

require __DIR__ . '/../layouts/header.php';

?>

<section class="content">

    <h1>Register New Employee</h1>

    <form action="index.php?page=store-employee" method="POST">

        <label>First Name</label><br>
        <input type="text" name="first_name" required>

        <br>

        <label>Last Name</label><br>
        <input type="text" name="last_name" required>

        <br>

        <label>Email</label><br>
        <input type="email" name="email" required>

        <br>

        <label>Phone</label><br>
        <input type="text" name="phone">

        <br>

        <label>Hire Date</label><br>
        <input type="date" name="hire_date">

        <br>

        <label>Department</label><br>

        <select name="department_id">

            <option value="">-- Unassigned --</option>

            <?php foreach ($departments as $department): ?>

                <option value="<?= htmlspecialchars($department['id']) ?>">
                    <?= htmlspecialchars($department['department_name']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br>

        <label>Position</label><br>

        <select name="position_id">

            <option value="">-- Unassigned --</option>

            <?php foreach ($positions as $position): ?>

                <option value="<?= htmlspecialchars($position['id']) ?>">
                    <?= htmlspecialchars($position['position_name']) ?>
                    <?php if (!empty($position['department_name'])): ?>
                        - <?= htmlspecialchars($position['department_name']) ?>
                    <?php endif; ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br>

        <button type="submit">Save Employee</button>

        <a href="index.php?page=employees" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
