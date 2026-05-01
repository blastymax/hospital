<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
$db = getDB();
$patient = $db->prepare("SELECT * FROM patients WHERE id=?");
$patient->execute([$id]);
$patient = $patient->fetch();
if (!$patient) { flash('error','Patient not found.'); redirect('/patients/index.php'); }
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
        $db->prepare("UPDATE patients SET name=?,age=?,gender=?,phone=?,address=? WHERE id=?")
           ->execute([$name,$age,$gender,$phone,$address,$id]);
        flash('success','Patient updated.');
        redirect('/patients/index.php');
    }
}
$pageTitle = 'Edit Patient - MediCore HMS';
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div><h1 class="page-title">Edit Patient</h1><p class="page-sub"><?= sanitize($patient['name']) ?></p></div>
    <a href="/patients/index.php" class="btn btn-outline">← Back</a>
  </div>
  <div class="card" style="max-width:600px">
    <?php if ($error): ?><div class="alert alert-error"><?= sanitize($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group"><label>Full Name *</label>
        <input type="text" name="name" class="form-control" value="<?= sanitize($_POST['name']??$patient['name']) ?>" required></div>
      <div class="form-row">
        <div class="form-group"><label>Age *</label>
          <input type="number" name="age" class="form-control" min="0" max="150" value="<?= (int)($_POST['age']??$patient['age']) ?>" required></div>
        <div class="form-group"><label>Gender *</label>
          <select name="gender" class="form-control" required>
            <?php foreach (['Male','Female','Other'] as $g): ?>
            <option value="<?= $g ?>" <?= ($_POST['gender']??$patient['gender'])===$g?'selected':'' ?>><?= $g ?></option>
            <?php endforeach; ?></select></div>
      </div>
      <div class="form-group"><label>Phone *</label>
        <input type="text" name="phone" class="form-control" value="<?= sanitize($_POST['phone']??$patient['phone']) ?>" required></div>
      <div class="form-group"><label>Address</label>
        <textarea name="address" class="form-control"><?= sanitize($_POST['address']??$patient['address']??'') ?></textarea></div>
      <button type="submit" class="btn btn-primary">Update Patient</button>
    </form>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
