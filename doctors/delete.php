<?php
require_once __DIR__.'/../config/database.php';
requireAdmin();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $db = getDB();
    $db->prepare("DELETE FROM doctors WHERE id=?")->execute([$id]);
    flash('success','Doctor deleted.');
}
redirect('/doctors/index.php');
