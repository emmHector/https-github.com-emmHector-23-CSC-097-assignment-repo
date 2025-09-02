<?php
require_once 'config.php';

function valid_email($e){ return filter_var($e, FILTER_VALIDATE_EMAIL); }

$id = (int)($_POST['id'] ?? 0);
$matric_no = trim($_POST['matric_no'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$department = trim($_POST['department'] ?? '');

$errors = [];
if ($id <= 0) $errors[] = 'Invalid ID';
if ($matric_no === '') $errors[] = 'Matric number is required';
if ($first_name === '') $errors[] = 'First name is required';
if ($last_name === '') $errors[] = 'Last name is required';
if (!valid_email($email)) $errors[] = 'Valid email is required';

if ($errors) {
    $msg = urlencode(implode(', ', $errors));
    header('Location: edit.php?id=' . $id . '&error=' . $msg);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE people SET matric_no = :matric_no, first_name = :first_name, last_name = :last_name, email = :email, department = :department WHERE id = :id");
    $stmt->execute([
        ':matric_no' => $matric_no,
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':email' => $email,
        ':department' => $department,
        ':id' => $id,
    ]);
    header('Location: index.php');
} catch (PDOException $e) {
    $msg = urlencode('Error: ' . $e->getMessage());
    header('Location: edit.php?id=' . $id . '&error=' . $msg);
}
