<?php
require_once 'config.php';

$keyword = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM people";
$params = [];
if ($keyword !== '') {
    $sql .= " WHERE matric_no LIKE :kw OR first_name LIKE :kw OR last_name LIKE :kw OR email LIKE :kw OR department LIKE :kw";
    $params[':kw'] = '%' . $keyword . '%';
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Registration System</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="card header">
    <h1></h1>
    <div class="actions">
      <a class="btn" href="create.php">+ Add Student</a>
    </div>
  </div>

  <div class="card">
    <table>
      <thead>
        <tr>
          <th>Id</th>
          <th>Matric No</th>
          <th>Name</th>
          <th>Email</th>
          <th>Department</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$students): ?>
          <tr><td colspan="7">No students found.</td></tr>
        <?php else: foreach ($students as $i => $s): ?>
          <tr>
            <td><?php echo $i + 1; ?></td>
            <td><?php echo h($s['matric_no']); ?></td>
            <td><?php echo h($s['first_name'] . ' ' . $s['last_name']); ?></td>
            <td><?php echo h($s['email']); ?></td>
            <td><?php echo h($s['department']); ?></td>
            <td>
              <form action="delete.php" method="post" style="display:inline" onsubmit="return confirm('Delete this student?');">
                <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                <input type="submit" class="btn danger" value="Delete">
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <footer> © Ekoro CSC 282 </footer>
</div>
</body>
</html>
