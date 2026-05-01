<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
$db = getDB();
$st = $db->prepare("SELECT * FROM patients WHERE id=?");
$st->execute([$id]);
$patient = $st->fetch();
if (!$patient) { flash('error','Patient not found.'); redirect('/patients/index.php'); }
$apts = $db->prepare("SELECT a.*, d.name AS doctor_name FROM appointments a JOIN doctors d ON a.doctor_id=d.id WHERE a.patient_id=? ORDER BY a.appointment_date DESC");
$apts->execute([$id]);
$apts = $apts->fetchAll();
$pageTitle = 'Patient - '.$patient['name'];
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div><h1 class="page-title"><?= sanitize($patient['name']) ?></h1><p class="page-sub">Patient Details</p></div>
    <div style="display:flex;gap:.5rem">
      <a href="/patients/edit.php?id=<?= $id ?>" class="btn btn-primary">Edit</a>
      <a href="/patients/index.php" class="btn btn-outline">← Back</a>
    </div>
  </div>
  <div class="card" style="margin-bottom:1.5rem">
    <div class="card-header"><span class="card-title">Personal Information</span></div>
    <table>
      <tr><th style="width:200px">Name</th><td><?= sanitize($patient['name']) ?></td></tr>
      <tr><th>Age</th><td><?= (int)$patient['age'] ?> years</td></tr>
      <tr><th>Gender</th><td><?= sanitize($patient['gender']) ?></td></tr>
      <tr><th>Phone</th><td><?= sanitize($patient['phone']) ?></td></tr>
      <tr><th>Address</th><td><?= sanitize($patient['address']??'-') ?></td></tr>
    </table>
  </div>
  <div class="card">
    <div class="card-header">
      <span class="card-title">Appointments (<?= count($apts) ?>)</span>
      <a href="/appointments/add.php?patient_id=<?= $id ?>" class="btn btn-sm btn-primary">+ Add Appointment</a>
    </div>
    <?php if (empty($apts)): ?>
    <div class="empty"><div class="icon">📅</div><p>No appointments yet</p></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Notes</th></tr></thead>
      <tbody>
      <?php foreach ($apts as $a): ?>
      <tr>
        <td><?= sanitize($a['doctor_name']) ?></td>
        <td><?= formatDate($a['appointment_date']) ?></td>
        <td><?= formatTime($a['appointment_time']) ?></td>
        <td><?= statusBadge($a['status']) ?></td>
        <td><?= sanitize(substr($a['notes']??'',0,50)) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
