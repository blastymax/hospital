<?php
require_once __DIR__.'/config/database.php';
requireLogin();
$db = getDB();
$patients    = $db->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$doctors     = $db->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$appointments= $db->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$scheduled   = $db->query("SELECT COUNT(*) FROM appointments WHERE status='Scheduled'")->fetchColumn();
$recent_apt  = $db->query("SELECT a.*, p.name AS patient_name, d.name AS doctor_name FROM appointments a JOIN patients p ON a.patient_id=p.id JOIN doctors d ON a.doctor_id=d.id ORDER BY a.appointment_date DESC, a.appointment_time DESC LIMIT 8")->fetchAll();
$recent_pat  = $db->query("SELECT * FROM patients ORDER BY id DESC LIMIT 5")->fetchAll();
$pageTitle = 'Dashboard - MediCore HMS';
include __DIR__.'/includes/header.php';
?>
<div class="container">
  <h1 class="page-title">Dashboard</h1>
  <p class="page-sub">Welcome back, <?= sanitize($_SESSION['user_name']) ?> &nbsp;·&nbsp; <?= roleBadge($_SESSION['user_role']) ?></p>

  <div class="stats-grid">
    <div class="stat-card blue">
      <div class="label">Total Patients</div>
      <div class="value"><?= $patients ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Doctors</div>
      <div class="value"><?= $doctors ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Appointments</div>
      <div class="value"><?= $appointments ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Scheduled</div>
      <div class="value"><?= $scheduled ?></div>
    </div>
  </div>

  <div class="card" style="margin-bottom:1.5rem">
    <div class="card-header">
      <span class="card-title">Recent Appointments</span>
      <a href="/appointments/index.php" class="btn btn-outline btn-sm">View All</a>
    </div>
    <?php if (empty($recent_apt)): ?>
    <div class="empty"><div class="icon">📅</div><p>No appointments yet</p></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($recent_apt as $a): ?>
      <tr>
        <td><?= sanitize($a['patient_name']) ?></td>
        <td><?= sanitize($a['doctor_name']) ?></td>
        <td><?= formatDate($a['appointment_date']) ?></td>
        <td><?= formatTime($a['appointment_time']) ?></td>
        <td><?= statusBadge($a['status']) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-title">Recent Patients</span>
      <a href="/patients/index.php" class="btn btn-outline btn-sm">View All</a>
    </div>
    <?php if (empty($recent_pat)): ?>
    <div class="empty"><div class="icon">👥</div><p>No patients yet</p></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($recent_pat as $p): ?>
      <tr>
        <td><?= sanitize($p['name']) ?></td>
        <td><?= (int)$p['age'] ?></td>
        <td><?= sanitize($p['gender']) ?></td>
        <td><?= sanitize($p['phone']) ?></td>
        <td><a href="/patients/view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">View</a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
