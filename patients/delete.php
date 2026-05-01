<?php
require_once __DIR__.'/../config/database.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $db = getDB();
    $db->prepare("DELETE FROM appointments WHERE patient_id=?")->execute([$id]);
    $db->prepare("DELETE FROM patients WHERE id=?")->execute([$id]);
    flash('success','Patient deleted.');
}
redirect('/patients/index.php');
