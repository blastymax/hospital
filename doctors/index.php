<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$db = getDB();
$doctors = $db->query("SELECT * FROM doctors ORDER BY name")->fetchAll();
$pageTitle = 'Doctors - MediCore HMS';
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div><h1 class="page-title">Doctors</h1><p class="page-sub"><?= count($doctors) ?> doctor<?= count($doctors)!==1?'s':'' ?></p></div>
    <?php if ($_SESSION['user_role']==='admin'): ?>
    <a href="/doctors/add.php" class="btn btn-primary">+ Add Doctor</a>
    <?php endif; ?>
  </div>
  <div class="card">
    <?php if (empty($doctors)): ?>
    <div class="empty"><div class="icon">👨‍⚕️</div><p>No doctors registered yet</p></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>#</th><th>Name</th><th>Specialty</th><th>Phone</th><th>Email</th><?php if($_SESSION['user_role']==='admin'): ?><th>Actions</th><?php endif; ?></tr></thead>
      <tbody>
      <?php foreach ($doctors as $i => $d): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><strong><?= sanitize($d['name']) ?></strong></td>
        <td><?= sanitize($d['specialty']) ?></td>
        <td><?= sanitize($d['phone']) ?></td>
        <td><?= sanitize($d['email']) ?></td>
        <?php if($_SESSION['user_role']==='admin'): ?>
        <td>
          <div class="td-actions">
            <a href="/doctors/edit.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="/doctors/delete.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger" data-confirm="Delete this doctor?">Delete</a>
          </div>
        </td>
        <?php endif; ?>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>