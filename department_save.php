<?php
require 'db.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: departments.php");
    exit;
}

$id   = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
$name = trim($_POST['name'] ?? '');
$head = trim($_POST['head'] ?? '');

// Server-side validation
if ($name === '' || $head === '') {
    // Redirect back with error
    $query = $id ? "?id=$id&error=validation" : "?error=validation";
    header("Location: department_form.php$query");
    exit;
}

// Sanitise lengths
$name = mb_substr($name, 0, 100);
$head = mb_substr($head, 0, 100);

if ($id) {
    $stmt = $pdo->prepare("UPDATE departments SET name = ?, head = ? WHERE id = ?");
    $stmt->execute([$name, $head, $id]);
} else {
    $stmt = $pdo->prepare("INSERT INTO departments (name, head) VALUES (?, ?)");
    $stmt->execute([$name, $head]);
}

header("Location: departments.php?success=saved");
exit;
?>