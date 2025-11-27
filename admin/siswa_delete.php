<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $del = $mysqli->prepare("DELETE FROM siswa WHERE id=?");
    $del->bind_param('i', $id);
    $del->execute();
}

header("Location: siswa.php");
exit;
