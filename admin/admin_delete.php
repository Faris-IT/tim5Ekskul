<?php
// admin/admin_delete.php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../verif/login_admin.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if ($id > 0 && $id != $_SESSION['admin_id']) {
    $del = $mysqli->prepare("DELETE FROM admin_users WHERE id = ?");
    $del->bind_param('i', $id);
    $del->execute();
    $del->close();
}
header('Location: admins.php');
exit;
