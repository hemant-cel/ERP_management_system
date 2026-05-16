<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: employees.php");
    exit;
}

$id            = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
$name          = trim($_POST['name']          ?? '');
$email         = trim($_POST['email']         ?? '');
$mobile        = trim($_POST['mobile']        ?? '');
$salary        = trim($_POST['salary']        ?? '');
$join_date     = trim($_POST['join_date']     ?? '');
$department_id = trim($_POST['department_id'] ?? '');

// Server-side validation
$errors = [];
if ($name          === '') $errors[] = 'Name is required.';
if ($email         === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
if ($mobile        === '') $errors[] = 'Mobile is required.';
if ($salary        === '' || !is_numeric($salary) || (float)$salary < 0) $errors[] = 'A valid salary is required.';
if ($join_date     === '') $errors[] = 'Join date is required.';
if ($department_id === '') $errors[] = 'Department is required.';

if (!empty($errors)) {
    $back = $id ? "employee_form.php?id=$id&error=validation" : "employee_form.php?error=validation";
    header("Location: $back");
    exit;
}

// Sanitise
$name          = mb_substr($name,   0, 100);
$email         = mb_substr($email,  0, 150);
$mobile        = mb_substr($mobile, 0, 15);
$salary        = number_format((float)$salary, 2, '.', '');
$department_id = (int)$department_id;

// Verify department exists
$deptCheck = $pdo->prepare("SELECT id FROM departments WHERE id = ?");
$deptCheck->execute([$department_id]);
if (!$deptCheck->fetch()) {
    header("Location: employee_form.php?error=invalid_dept");
    exit;
}

if ($id) {
    $stmt = $pdo->prepare("
        UPDATE employees 
        SET name=?, email=?, mobile=?, salary=?, join_date=?, department_id=? 
        WHERE id=?
    ");
    $stmt->execute([$name, $email, $mobile, $salary, $join_date, $department_id, $id]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO employees (name, email, mobile, salary, join_date, department_id) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$name, $email, $mobile, $salary, $join_date, $department_id]);
}

header("Location: employees.php?success=saved");
exit;
?>