<?php
require_once 'config.php';

function valid_email($e){ return filter_var($e, FILTER_VALIDATE_EMAIL); }

$matric_no = trim($_POST['matric_no'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$department = trim($_POST['department'] ?? '');

$errors = [];
if ($matric_no === '') $errors[] = 'Matric number is required';
if ($first_name === '') $errors[] = 'First name is required';
if ($last_name === '') $errors[] = 'Last name is required';
if (!valid_email($email)) $errors[] = 'Valid email is required';

if ($errors) {
    $query = http_build_query(['e' => $errors]);
    header('Location: create.php?' . $query);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO people (matric_no, first_name, last_name, email, department) VALUES (:matric_no, :first_name, :last_name, :email, :department)");
    $stmt->execute([
        ':matric_no' => $matric_no,
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':email' => $email,
        ':department' => $department,
    ]);
    header('Location: index.php');
} catch (PDOException $e) {
    $msg = urlencode('Error: ' . $e->getMessage());
    header('Location: create.php?error=' . $msg);
}
