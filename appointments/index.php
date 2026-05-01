<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$db = getDB();
$filter = $_GET['status'] ?? '';
if ($filter) {
    $st = $db->prepare("SELECT a.*,p.name AS patient_name,d.name AS doctor_name FROM appointments a JOIN patients p ON a.patient_id=p.id JOIN doctors d ON a.doctor_id=d.id WHERE a.status=? ORDER BY a.appointment_date DESC,a.appointment_time DESC");
    $st->execute([$filter]);
} else {
    $st = $db->query("SELECT a.*,p.name AS patient_name,d.name AS doctor_name FROM appointments a JOIN patients p ON a.patient_id=p.id JOIN doctors d ON a.doctor_id=d.id ORDER BY a.appointment_date DESC,a.appointment_time DESC");
}
$apts = $st->fetchAll();
$pageTitle = 'Appointments - MediCore HMS';
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div><h1 class="page-title">Appointments</h1><p class="page-sub"><?= count($apts) ?> appointment<?= count($apts)!==1?'s':'' ?></p></div>
    <a href="/appointments/add.php" class="btn btn-primary">+ New Appointment</a>
  </div>
  <div class="card" style="margin-bottom:1rem;padding:1rem">
    <form method="GET" style="display:flex;gap:.75rem;align-items:center">
      <label style="font-weight:600;font-size:.9rem">Filter:</label>
      <?php foreach ([''=>'All','Scheduled'=>'Scheduled','Completed'=>'Completed','Cancelled'=>'Cancelled'] as $v=>$l): ?>
      <a href="/appointments/index.php<?= $v?"?status=$v":'' ?>" class="btn btn-sm <?= $filter===$v?'btn-primary':'btn-outline' ?>"><?= $l ?></a>
      <?php endforeach; ?>
    </form>
  </div>
  <div class="card">
    <?php if (empty($apts)): ?>
    <div class="empty"><div class="icon">📅</div><p>No appointments found</p></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Notes</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($apts as $a): ?>
      <tr>
        <td><a href="/patients/view.php?id=<?= $a['patient_id'] ?>"><?= sanitize($a['patient_name']) ?></a></td>
        <td><?= sanitize($a['doctor_name']) ?></td>
        <td><?= formatDate($a['appointment_date']) ?></td>
        <td><?= formatTime($a['appointment_time']) ?></td>
        <td><?= statusBadge($a['status']) ?></td>
        <td><?= sanitize(substr($a['notes']??'',0,40)) ?></td>
        <td>
          <div class="td-actions">
            <a href="/appointments/edit.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="/appointments/delete.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-danger" data-confirm="Delete this appointment?">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>