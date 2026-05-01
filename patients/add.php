<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $age_input = $_POST['age'] ?? '';
    $age     = (int)$age_input;
    $gender  = $_POST['gender'] ?? '';
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($name === '' || $age_input === '' || !$gender || !$phone) {
        $error = 'Name, age, gender and phone are required.';
    } else {
        $db = getDB();
        $db->prepare("INSERT INTO patients (name,age,gender,phone,address) VALUES (?,?,?,?,?)")
           ->execute([$name,$age,$gender,$phone,$address]);
        flash('success', 'Patient added successfully.');
        redirect('/patients/index.php');
    }
}
$pageTitle = 'Add Patient - MediCore HMS';
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div><h1 class="page-title">Add Patient</h1><p class="page-sub">Register a new patient</p></div>
    <a href="/patients/index.php" class="btn btn-outline">← Back</a>
  </div>
  <div class="card" style="max-width:600px">
    <?php if ($error): ?><div class="alert alert-error"><?= sanitize($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Full Name *</label>
        <input type="text" name="name" class="form-control" value="<?= sanitize($_POST['name']??'') ?>" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Age *</label>
          <input type="number" name="age" class="form-control" min="0" max="150" value="<?= (int)($_POST['age']??0) ?>" required>
        </div>
        <div class="form-group">
          <label>Gender *</label>
          <select name="gender" class="form-control" required>
            <option value="">Select...</option>
            <?php foreach (['Male','Female','Other'] as $g): ?>
            <option value="<?= $g ?>" <?= ($_POST['gender']??'')===$g?'selected':'' ?>><?= $g ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Phone *</label>
        <input type="text" name="phone" class="form-control" value="<?= sanitize($_POST['phone']??'') ?>" required>
      </div>
      <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control"><?= sanitize($_POST['address']??'') ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Save Patient</button>
    </form>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
