<?php
require 'db.php';

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

$departments = $pdo->query("
    SELECT d.*, COUNT(e.id) AS emp_count
    FROM departments d
    LEFT JOIN employees e ON e.department_id = d.id
    GROUP BY d.id
    ORDER BY d.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments – ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>body { background:#f0f2f5; }</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-building me-2"></i>ERP Management System</a>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-diagram-3 me-2 text-primary"></i>Departments</h4>
        <div>
            <a href="index.php" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-arrow-left me-1"></i>Back</a>
            <a href="department_form.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Department</a>
        </div>
    </div>

    <?php if ($success === 'saved'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Department saved successfully. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($error === 'has_employees'): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-2"></i>Cannot delete: this department still has employees assigned to it. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($success === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Department deleted successfully. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Department Name</th>
                        <th>Department Head</th>
                        <th class="text-center">Employees</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($departments)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No departments found. <a href="department_form.php">Add one</a>.</td></tr>
                <?php else: ?>
                    <?php foreach ($departments as $i => $dept): ?>
                    <tr>
                        <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($dept['name']) ?></td>
                        <td><?= htmlspecialchars($dept['head']) ?></td>
                        <td class="text-center">
                            <span class="badge bg-primary rounded-pill"><?= (int)$dept['emp_count'] ?></span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="department_form.php?id=<?= (int)$dept['id'] ?>" class="btn btn-warning btn-sm me-1">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <a href="department_delete.php?id=<?= (int)$dept['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete department \'<?= htmlspecialchars(addslashes($dept['name'])) ?>\'? This cannot be undone.')">
                                <i class="bi bi-trash me-1"></i>Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>