<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}
// admin/ekskul_delete.php
require_once __DIR__ . '/../pengaturan/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // jika ada pendaftaran terkait, constraint FK akan otomatis hapus (ON DELETE CASCADE) jika sesuai, 
    // tapi bila ingin mencegah hapus ketika masih ada pendaftar, lakukan cek dulu:
    $check = $mysqli->prepare("SELECT COUNT(*) AS cnt FROM pendaftaran WHERE ekskul_id = ?");
    $check->bind_param('i', $id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();
    $check->close();

    if ($res['cnt'] > 0) {
        // mencegah hapus bila ada pendaftar (pilihan desain). Alternatif: tetap hapus dan cascade.
        // Anda bisa mengganti logika ini sesuai keinginan.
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
