<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$db = getDB();
$patients = $db->query("SELECT id,name FROM patients ORDER BY name")->fetchAll();
$doctors  = $db->query("SELECT id,name,specialty FROM doctors ORDER BY name")->fetchAll();
$error = '';
$prefill_patient = (int)($_GET['patient_id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid    = (int)($_POST['patient_id'] ?? 0);
    $did    = (int)($_POST['doctor_id'] ?? 0);
    $date   = $_POST['appointment_date'] ?? '';
    $time   = $_POST['appointment_time'] ?? '';
    $status = $_POST['status'] ?? 'Scheduled';
    $notes  = trim($_POST['notes'] ?? '');
    if (!$pid || !$did || !$date || !$time) {
        $error = 'Patient, doctor, date and time are required.';
    } else {
        $db->prepare("INSERT INTO appointments (patient_id,doctor_id,appointment_date,appointment_time,status,notes) VALUES (?,?,?,?,?,?)")
           ->execute([$pid,$did,$date,$time,$status,$notes]);
        flash('success','Appointment created.');
        redirect('/appointments/index.php');
    }
}
$pageTitle = 'New Appointment - MediCore HMS';
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div><h1 class="page-title">New Appointment</h1></div>
    <a href="/appointments/index.php" class="btn btn-outline">← Back</a>
  </div>
  <div class="card" style="max-width:600px">
    <?php if ($error): ?><div class="alert alert-error"><?= sanitize($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group"><label>Patient *</label>
        <select name="patient_id" class="form-control" required>
          <option value="">Select patient...</option>
          <?php foreach ($patients as $p): ?>
          <option value="<?= $p['id'] ?>" <?= ((int)($_POST['patient_id']??$prefill_patient)===$p['id'])?'selected':'' ?>><?= sanitize($p['name']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="form-group"><label>Doctor *</label>
        <select name="doctor_id" class="form-control" required>
          <option value="">Select doctor...</option>
          <?php foreach ($doctors as $d): ?>
          <option value="<?= $d['id'] ?>" <?= ((int)($_POST['doctor_id']??0)===$d['id'])?'selected':'' ?>><?= sanitize($d['name']) ?> — <?= sanitize($d['specialty']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="form-row">
        <div class="form-group"><label>Date *</label>
          <input type="date" name="appointment_date" class="form-control" value="<?= sanitize($_POST['appointment_date']??'') ?>" required></div>
        <div class="form-group"><label>Time *</label>
          <input type="time" name="appointment_time" class="form-control" value="<?= sanitize($_POST['appointment_time']??'') ?>" required></div>
      </div>
      <div class="form-group"><label>Status</label>
        <select name="status" class="form-control">
          <?php foreach (['Scheduled','Completed','Cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= ($_POST['status']??'Scheduled')===$s?'selected':'' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="form-group"><label>Notes</label>
        <textarea name="notes" class="form-control"><?= sanitize($_POST['notes']??'') ?></textarea></div>
      <button type="submit" class="btn btn-primary">Create Appointment</button>
    </form>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>