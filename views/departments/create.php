
<?php

$pageTitle = 'Add Department';
$currentPage = 'departments';

require __DIR__ . '/../layouts/header.php';

?>

<section class="content">

    <h1>Create Department</h1>

    <form action="index.php?page=store-department" method="POST">

        <label>Department Name</label><br>

        <input
            type="text"
            name="department_name"
            placeholder="Example: Human Resources"
            maxlength="100"
            required
        >

        <br>

        <label>Description</label><br>

        <textarea
            name="description"
            rows="5"
            placeholder="Enter department description"
            style="width:100%; max-width:400px; padding:10px;"
        ></textarea>

        <br><br>

        <button type="submit">Save Department</button>

        <a href="index.php?page=departments"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
