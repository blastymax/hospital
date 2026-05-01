<?php
$role = $_SESSION['user_role'] ?? '';
$name = $_SESSION['user_name'] ?? '';
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'MediCore HMS' ?></title>
<link rel="stylesheet" href="/style.css">
</head>
<body>
<nav class="navbar">
  <div class="nav-brand">🏥 <span>MediCore HMS</span></div>
  <div class="nav-links">
    <span class="nav-user">👤 <?= sanitize($name) ?></span>
    <a href="/dashboard.php" class="<?= $page==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="/patients/index.php" class="<?= strpos($_SERVER['PHP_SELF'],'/patients/')!==false?'active':'' ?>">Patients</a>
    <a href="/doctors/index.php" class="<?= strpos($_SERVER['PHP_SELF'],'/doctors/')!==false?'active':'' ?>">Doctors</a>
    <a href="/appointments/index.php" class="<?= strpos($_SERVER['PHP_SELF'],'/appointments/')!==false?'active':'' ?>">Appointments</a>
    <a href="/records/index.php" class="<?= strpos($_SERVER['PHP_SELF'],'/records/')!==false?'active':'' ?>">Records</a>
    <?php if($role==='admin'): ?>
    <a href="/users/index.php" class="<?= strpos($_SERVER['PHP_SELF'],'/users/')!==false?'active':'' ?>">Users</a>
    <?php endif; ?>
    <a href="/auth/logout.php" class="logout">Sign Out</a>
  </div>
</nav>
<?php
$flash = getFlash();
if ($flash): ?>
<div class="container" style="padding-bottom:0">
  <div class="alert alert-<?= $flash['type'] ?>"><?= sanitize($flash['msg']) ?></div>
</div>
<?php endif; ?>
