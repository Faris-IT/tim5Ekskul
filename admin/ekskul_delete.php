<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}
require_once __DIR__ . '/../pengaturan/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $check = $mysqli->prepare("SELECT COUNT(*) AS cnt FROM pendaftaran WHERE ekskul_id = ?");
    $check->bind_param('i', $id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();
    $check->close();

    if ($res['cnt'] > 0) {
        header("Location: ekskul.php?msg=exists");
        exit;
    } else {
        $del = $mysqli->prepare("DELETE FROM ekstrakurikuler WHERE id = ?");
        $del->bind_param('i', $id);
        $del->execute();
        $del->close();
    }
}

header("Location: ekskul.php");
exit;
