<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$department = ['name' => '', 'head' => ''];
$errors = [];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM departments WHERE id = ?");
    $stmt->execute([$id]);
    $department = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$department) {
        die("Department not found.");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Edit' : 'Add' ?> Department – ERP</title>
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
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-diagram-3 me-2 text-primary"></i>
                        <?= $id ? 'Edit Department' : 'Add New Department' ?>
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="department_save.php" method="post" novalidate>
                        <input type="hidden" name="id" value="<?= $id ? (int)$id : '' ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= htmlspecialchars($department['name']) ?>"
                                   maxlength="100" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Department Head <span class="text-danger">*</span></label>
                            <input type="text" name="head" class="form-control"
                                   value="<?= htmlspecialchars($department['head']) ?>"
                                   maxlength="100" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg me-1"></i>Save Department
                            </button>
                            <a href="departments.php" class="btn btn-outline-secondary">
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
// Client-side validation
document.querySelector('form').addEventListener('submit', function(e) {
    const inputs = this.querySelectorAll('input[required]');
    let valid = true;
    inputs.forEach(inp => {
        if (!inp.value.trim()) {
            inp.classList.add('is-invalid');
            valid = false;
        } else {
            inp.classList.remove('is-invalid');
        }
    });
    if (!valid) e.preventDefault();
});
</script>
</body>
</html>