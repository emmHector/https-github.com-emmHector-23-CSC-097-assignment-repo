<?php
require_once 'config.php';
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare("DELETE FROM people WHERE id = :id");
$stmt->execute([':id' => $id]);
header('Location: index.php');
