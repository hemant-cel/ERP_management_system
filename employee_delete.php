<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header("Location: employees.php");
    exit;
}

// Verify employee exists before deleting
$stmt = $pdo->prepare("SELECT id FROM employees WHERE id = ?");
$stmt->execute([$id]);
if (!$stmt->fetch()) {
    header("Location: employees.php");
    exit;
}

$del = $pdo->prepare("DELETE FROM employees WHERE id = ?");
$del->execute([$id]);

header("Location: employees.php?success=deleted");
exit;
?>