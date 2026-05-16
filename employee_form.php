<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$employee = [
    'name'          => '',
    'email'         => '',
    'mobile'        => '',
    'salary'        => '',
    'join_date'     => '',
    'department_id' => ''
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$employee) {
        die("Employee not found.");
    }
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Edit' : 'Add' ?> Employee – ERP</title>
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
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-person me-2 text-success"></i>
                        <?= $id ? 'Edit Employee' : 'Add New Employee' ?>
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="employee_save.php" method="post" novalidate>
                        <input type="hidden" name="id" value="<?= $id ? (int)$id : '' ?>">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                       value="<?= htmlspecialchars($employee['name']) ?>"
                                       maxlength="100" required autofocus>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($employee['email']) ?>"
                                       maxlength="150" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mobile <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" class="form-control"
                                       value="<?= htmlspecialchars($employee['mobile']) ?>"
                                       maxlength="15" pattern="[0-9+\- ]{7,15}" required>
                                <div class="form-text">Digits only, 7–15 characters.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Salary (₹) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="salary" class="form-control"
                                       value="<?= htmlspecialchars($employee['salary']) ?>"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Join Date <span class="text-danger">*</span></label>
                                <input type="date" name="join_date" class="form-control"
                                       value="<?= htmlspecialchars($employee['join_date']) ?>"
                                       max="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                                <select name="department_id" class="form-select" required>
                                    <option value="">-- Select Department --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= (int)$dept['id'] ?>"
                                            <?= ((int)$employee['department_id'] === (int)$dept['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dept['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (empty($departments)): ?>
                                    <div class="form-text text-warning"><i class="bi bi-exclamation-triangle me-1"></i>No departments found. <a href="department_form.php">Add a department first</a>.</div>
                                <?php endif; ?>
                            </div>

                        </div><!-- row -->

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg me-1"></i>Save Employee
                            </button>
                            <a href="employees.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg me-1"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('form').addEventListener('submit', function(e) {
    let valid = true;
    this.querySelectorAll('[required]').forEach(el => {
        if (!el.value.trim()) {
            el.classList.add('is-invalid');
            valid = false;
        } else {
            el.classList.remove('is-invalid');
        }
    });
    if (!valid) e.preventDefault();
});
</script>
</body>
</html>