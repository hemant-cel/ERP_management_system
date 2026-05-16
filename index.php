<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .card-module {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            transition: transform .2s, box-shadow .2s;
            cursor: pointer;
        }
        .card-module:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.13);
        }
        .icon-wrap {
            width: 64px; height: 64px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1rem;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-building me-2"></i>ERP Management System
        </a>
        <span class="text-white-50 small">v1.0</span>
    </div>
</nav>

<?php
require 'db.php';

// Fetch quick stats
try {
    $totalDepts = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
    $totalEmps  = $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
    $totalSalary = $pdo->query("SELECT COALESCE(SUM(salary),0) FROM employees")->fetchColumn();
} catch (PDOException $e) {
    $totalDepts  = 0;
    $totalEmps   = 0;
    $totalSalary = 0;
}
?>

<div class="container py-5">

    <!-- Welcome Banner -->
    <div class="alert alert-primary d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
        <div>Welcome to the <strong>ERP Management System</strong>. Manage your departments and employees from one place.</div>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card stat-card p-4 text-center">
                <div class="text-muted small mb-1">Total Departments</div>
                <div class="display-6 fw-bold text-primary"><?= (int)$totalDepts ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-4 text-center">
                <div class="text-muted small mb-1">Total Employees</div>
                <div class="display-6 fw-bold text-success"><?= (int)$totalEmps ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-4 text-center">
                <div class="text-muted small mb-1">Total Monthly Salary</div>
                <div class="display-6 fw-bold text-warning">₹<?= number_format((float)$totalSalary, 2) ?></div>
            </div>
        </div>
    </div>

    <!-- Module Cards -->
    <h5 class="fw-semibold mb-3 text-muted">Modules</h5>
    <div class="row g-4">

        <div class="col-md-6">
            <a href="departments.php" class="text-decoration-none">
                <div class="card card-module p-4 text-center">
                    <div class="icon-wrap bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Departments</h5>
                    <p class="text-muted mb-0">Add, edit, and manage company departments and their heads.</p>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="employees.php" class="text-decoration-none">
                <div class="card card-module p-4 text-center">
                    <div class="icon-wrap bg-success bg-opacity-10 text-success">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Employees</h5>
                    <p class="text-muted mb-0">Manage employee records, salaries, and department assignments.</p>
                </div>
            </a>
        </div>

    </div>
</div>

<footer class="text-center text-muted py-4 small border-top mt-5">
    &copy; <?= date('Y') ?> ERP Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>