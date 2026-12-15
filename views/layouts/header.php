
<?php
$pageTitle = $pageTitle ?? 'Employee Management System';
$currentPage = $currentPage ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1e293b;
            padding: 25px 18px;
            color: white;
            flex-shrink: 0;
        }

        .sidebar h2 {
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
        }

        h1, h2 {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border-bottom: 1px solid #e2e8f0;
            padding: 13px;
            text-align: left;
        }

        th {
            background: #f8fafc;
        }

        input, select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            width: 100%;
            max-width: 400px;
            margin: 8px 0 18px;
        }

        button, .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-danger {
            background: #dc2626;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        .actions button {
            margin: 0;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border-left: 5px solid #2563eb;
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
        }

        .card h3 {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
        }

        .card.active-card {
            border-color: #16a34a;
        }

        .card.inactive-card {
            border-color: #eab308;
        }

        .card.archived-card {
            border-color: #64748b;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .main {
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <h2>EMS</h2>

    <a href="index.php?page=dashboard"
       class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
        Dashboard
    </a>

    <a href="index.php?page=employees"
       class="<?= $currentPage === 'employees' ? 'active' : '' ?>">
        Employees
    </a>

    <a href="index.php?page=add-employee"
       class="<?= $currentPage === 'add-employee' ? 'active' : '' ?>">
        Add Employee
    </a>
    
    <a href="index.php?page=departments"
   class="<?= $currentPage === 'departments' ? 'active' : '' ?>">
    Departments
</a>

    <a href="index.php?page=archive-records"
   class="<?= $currentPage === 'archive-records' ? 'active' : '' ?>">
    Archive Records
</a>

</aside>

<main class="main">

    <header class="topbar">
        <h2><?= htmlspecialchars($pageTitle) ?></h2>
    </header>
