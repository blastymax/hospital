<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$db = getDB();
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $st = $db->prepare("SELECT * FROM patients WHERE name LIKE ? OR phone LIKE ? ORDER BY name");
    $st->execute(["%$search%", "%$search%"]);
} else {
    $st = $db->query("SELECT * FROM patients ORDER BY name");
}
$patients = $st->fetchAll();
$pageTitle = 'Patients - MediCore HMS';
include __DIR__.'/../includes/header.php';
?>
<div class="container">
  <div class="header-row">
    <div>
      <h1 class="page-title">Patients</h1>
      <p class="page-sub"><?= count($patients) ?> patient<?= count($patients)!==1?'s':'' ?> found</p>
    </div>
    <a href="/patients/add.php" class="btn btn-primary">+ Add Patient</a>
  </div>

  <div class="card" style="margin-bottom:1rem;padding:1rem">
    <form method="GET" style="display:flex;gap:.75rem">
      <input type="text" name="q" class="form-control" placeholder="Search by name or phone..." value="<?= sanitize($search) ?>" style="flex:1">
      <button type="submit" class="btn btn-primary">Search</button>
      <?php if($search): ?><a href="/patients/index.php" class="btn btn-outline">Clear</a><?php endif; ?>
    </form>
  </div>

  <div class="card">
    <?php if (empty($patients)): ?>
    <div class="empty"><div class="icon">👥</div><p>No patients found</p><a href="/patients/add.php" class="btn btn-primary" style="margin-top:.75rem">Add first patient</a></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>#</th><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th><th>Address</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($patients as $i => $p): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><strong><?= sanitize($p['name']) ?></strong></td>
        <td><?= (int)$p['age'] ?></td>
        <td><?= sanitize($p['gender']) ?></td>
        <td><?= sanitize($p['phone']) ?></td>
        <td><?= sanitize(substr($p['address']??'',0,30)) ?><?= strlen($p['address']??'')>30?'...':'' ?></td>
        <td>
          <div class="td-actions">
            <a href="/patients/view.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">View</a>
            <a href="/patients/edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="/patients/delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" data-confirm="Delete this patient and all their records?">Delete</a>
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
