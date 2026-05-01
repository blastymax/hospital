<?php
require_once __DIR__.'/../config/database.php';
redirectIfLoggedIn();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === '' || $pass === '') {
        $error = 'Please enter both username and password.';
    } else {
        $db = getDB();
        $st = $db->prepare("SELECT * FROM users WHERE username = ?");
        $st->execute([$user]);
        $row = $st->fetch();
        if ($row && password_verify($pass, $row['password'])) {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['full_name'];
            $_SESSION['user_role'] = $row['role'];
            $_SESSION['username']  = $row['username'];
            redirect('/dashboard.php');
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - MediCore HMS</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <span class="icon">🏥</span>
      <h1>MediCore HMS</h1>
      <p>Hospital Management System</p>
    </div>
    <?php if ($error): ?>
    <div class="alert alert-error"><?= sanitize($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter username" value="<?= sanitize($_POST['username']??'') ?>" required autofocus>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.75rem">Sign In</button>
    </form>
    <div class="demo-box">
      <strong>Demo Credentials (password: <code>password</code>)</strong>
      <div><span>admin</span> Admin &nbsp; <span>reception1</span> Receptionist &nbsp; <span>dr.carter</span> Doctor</div>
    </div>
  </div>
</div>
<script src="/script.js"></script>
</body>
</html>
