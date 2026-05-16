<?php
require 'db.php';

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

$sql = "
    SELECT e.*, d.name AS department_name 
    FROM employees e 
    LEFT JOIN departments d ON e.department_id = d.id 
    ORDER BY e.id DESC
";
$employees = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees – ERP</title>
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
        <h4 class="fw-bold mb-0"><i class="bi bi-people me-2 text-success"></i>Employees</h4>
        <div>
            <a href="index.php" class="btn btn-outline-secondary btn-sm me-2"><i class="bi bi-arrow-left me-1"></i>Back</a>
            <a href="employee_form.php" class="btn btn-success btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Employee</a>
        </div>
    </div>

    <?php if ($success === 'saved'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Employee saved successfully. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($success === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>Employee deleted successfully. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Salary (₹)</th>
                            <th>Join Date</th>
                            <th>Department</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($employees)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No employees found. <a href="employee_form.php">Add one</a>.</td></tr>
                    <?php else: ?>
                        <?php foreach ($employees as $i => $emp): ?>
                        <tr>
                            <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($emp['name']) ?></td>
                            <td><?= htmlspecialchars($emp['email']) ?></td>
                            <td><?= htmlspecialchars($emp['mobile']) ?></td>
                            <td><?= number_format((float)$emp['salary'], 2) ?></td>
                            <td><?= $emp['join_date'] ? date('d M Y', strtotime($emp['join_date'])) : '—' ?></td>
                            <td>
                                <?php if ($emp['department_name']): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                        <?= htmlspecialchars($emp['department_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="employee_form.php?id=<?= (int)$emp['id'] ?>" class="btn btn-warning btn-sm me-1">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <a href="employee_delete.php?id=<?= (int)$emp['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete employee \'<?= htmlspecialchars(addslashes($emp['name'])) ?>\'? This cannot be undone.')">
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
        <?php if (!empty($employees)): ?>
        <div class="card-footer bg-white text-muted small border-top px-4 py-2">
            Showing <?= count($employees) ?> employee<?= count($employees) !== 1 ? 's' : '' ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>