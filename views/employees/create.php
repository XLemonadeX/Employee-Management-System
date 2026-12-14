
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>
</head>
<body>

    <h1>Register Employee</h1>

    <form action="index.php?page=store-employee" method="POST">

        <label>First Name</label>
        <input type="text" name="first_name" required>
        <br><br>

        <label>Last Name</label>
        <input type="text" name="last_name" required>
        <br><br>

        <label>Email</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Phone</label>
        <input type="text" name="phone">
        <br><br>

        <label>Hire Date</label>
        <input type="date" name="hire_date">
        <br><br>

        <button type="submit">Save Employee</button>

    </form>

    <a href="index.php?page=employees">Back to Employees</a>

</body>
</html>
