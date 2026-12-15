
<?php

$pageTitle = 'Edit Department';
$currentPage = 'departments';

require __DIR__ . '/../layouts/header.php';

?>

<section class="content">

    <h1>Edit Department</h1>

    <form action="index.php?page=update-department" method="POST">

        <input type="hidden"
               name="id"
               value="<?= htmlspecialchars($department['id']) ?>">

        <label>Department Name</label><br>

        <input
            type="text"
            name="department_name"
            value="<?= htmlspecialchars($department['department_name']) ?>"
            maxlength="100"
            required
        >

        <br>

        <label>Description</label><br>

        <textarea
            name="description"
            rows="5"
            style="width:100%; max-width:400px; padding:10px;"
        ><?= htmlspecialchars($department['description'] ?? '') ?></textarea>

        <br><br>

        <button type="submit">Update Department</button>

        <a href="index.php?page=departments"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
