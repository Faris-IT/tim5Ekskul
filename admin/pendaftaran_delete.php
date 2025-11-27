<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}
// admin/pendaftaran_delete.php
require_once __DIR__ . '/../pengaturan/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $del = $mysqli->prepare("DELETE FROM pendaftaran WHERE id = ?");
    $del->bind_param('i', $id);
    $del->execute();
    $del->close();
}

header("Location: pendaftaran.php");
exit;
