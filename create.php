<?php require_once 'config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Student</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="card header">
    <h1>Add Student</h1>
    <div class="actions">
      <a class="btn secondary" href="index.php">← Back</a>
    </div>
  </div>

  <div class="card">
    <form method="post" action="store.php" class="form-grid">
      <div>
        <label>Matric Number</label>
        <input required name="matric_no" maxlength="50">
      </div>
      <div>
        <label>First Name</label>
        <input required name="first_name" maxlength="100">
      </div>
      <div>
        <label>Last Name</label>
        <input required name="last_name" maxlength="100">
      </div>
      <div>
        <label>Email</label>
        <input required type="email" name="email" maxlength="150">
      </div>
      <div>
      <div>
        <label>Department</label>
        <input name="department" maxlength="120">
      </div>
      <div style="grid-column: 1/-1; display:flex; gap:8px;">
        <input type="submit" value="Save">
        <a class="btn secondary" href="index.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
