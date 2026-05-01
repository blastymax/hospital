<?php
require_once __DIR__.'/../config/database.php';
requireAdmin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    if (!$name || !$specialty || !$phone || !$email) {
        $error = 'All fields are required.';
    } else {
        $db = getDB();
        $db->prepare("INSERT INTO doctors (name,specialty,phone,email) VALUES (?,?,?,?)")
           ->execute([$name,$specialty,$phone,$email]);
        flash('success','Doctor added.');
        redirect('/doctors/index.php');
    }
}
$pageTitle = 'Add Doctor - MediCore HMS';
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div><h1 class="page-title">Add Doctor</h1></div>
    <a href="/doctors/index.php" class="btn btn-outline">← Back</a>
  </div>
  <div class="card" style="max-width:600px">
    <?php if ($error): ?><div class="alert alert-error"><?= sanitize($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group"><label>Full Name *</label>
        <input type="text" name="name" class="form-control" value="<?= sanitize($_POST['name']??'') ?>" required></div>
      <div class="form-group"><label>Specialty *</label>
        <input type="text" name="specialty" class="form-control" value="<?= sanitize($_POST['specialty']??'') ?>" required></div>
      <div class="form-row">
        <div class="form-group"><label>Phone *</label>
          <input type="text" name="phone" class="form-control" value="<?= sanitize($_POST['phone']??'') ?>" required></div>
        <div class="form-group"><label>Email *</label>
          <input type="email" name="email" class="form-control" value="<?= sanitize($_POST['email']??'') ?>" required></div>
      </div>
      <button type="submit" class="btn btn-primary">Save Doctor</button>
    </form>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
