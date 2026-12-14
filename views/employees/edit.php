
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
</head>
<body>

    <h1>Edit Employee</h1>

    <form action="index.php?page=update-employee" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= htmlspecialchars($employee['id']) ?>"
        >

        <label>First Name:</label>
        <input
            type="text"
            name="first_name"
            value="<?= htmlspecialchars($employee['first_name']) ?>"
            required
        >
        <br><br>

        <label>Last Name:</label>
        <input
            type="text"
            name="last_name"
            value="<?= htmlspecialchars($employee['last_name']) ?>"
            required
        >
        <br><br>

        <label>Email:</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($employee['email']) ?>"
            required
        >
        <br><br>

        <label>Phone:</label>
        <input
            type="text"
            name="phone"
            value="<?= htmlspecialchars($employee['phone'] ?? '') ?>"
        >
        <br><br>

        <label>Hire Date:</label>
        <input
            type="date"
            name="hire_date"
            value="<?= htmlspecialchars($employee['hire_date'] ?? '') ?>"
        >
        <br><br>

        <label>Status:</label>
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
        <br><br>

        <button type="submit">Update Employee</button>

    </form>

    <a href="index.php?page=employees">Cancel</a>

</body>
</html>
