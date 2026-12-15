
<?php

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

$total = (int) ($stats['total_employees'] ?? 0);
$active = (int) ($stats['active_employees'] ?? 0);
$inactive = (int) ($stats['inactive_employees'] ?? 0);
$archived = (int) ($stats['archived_employees'] ?? 0);

require __DIR__ . '/../layouts/header.php';

?>

<section class="content">

    <h1>Welcome to EMS</h1>
    <p>Employee Management System overview.</p>

    <br>

    <div class="cards">

        <div class="card">
            <h3>Total Employees</h3>
            <p><?= $total ?></p>
        </div>

        <div class="card active-card">
            <h3>Active Employees</h3>
            <p><?= $active ?></p>
        </div>

        <div class="card inactive-card">
            <h3>Inactive Employees</h3>
            <p><?= $inactive ?></p>
        </div>

        <div class="card archived-card">
            <h3>Archived Employees</h3>
            <p><?= $archived ?></p>
        </div>

    </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
