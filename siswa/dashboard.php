<?php
// siswa/dashboard.php
session_start();
require_once __DIR__ . '/../pengaturan/db.php';

// Pastikan hanya siswa yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header('Location: ../login_siswa.php');
    exit;
}

if (empty($_SESSION['siswa_id'])) {
    header('Location: ../verif/login_siswa.php');
    exit;
}

$siswa_id   = intval($_SESSION['siswa_id']);
$siswa_nama = htmlspecialchars($_SESSION['siswa_nama'] ?? 'Siswa');

// Hitung data statistik
$totalEkskul = (int)($mysqli->query("SELECT COUNT(*) AS c FROM ekstrakurikuler")->fetch_assoc()['c'] ?? 0);
$totalPendaftaranAll = (int)($mysqli->query("SELECT COUNT(*) AS c FROM pendaftaran")->fetch_assoc()['c'] ?? 0);

$stmt = $mysqli->prepare("SELECT COUNT(*) AS c FROM pendaftaran WHERE siswa_id = ?");
$stmt->bind_param("i", $siswa_id);
$stmt->execute();
$totalPendaftaranSaya = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);
$stmt->close();

// panggil header yang sudah berisi sidebar + wrapper layout
include __DIR__ . '/../muat/header.php';
?>

<div class="container-fluid">
    <h1 class="mb-4">Dashboard Siswa</h1>

    <div class="row g-3">

        <h4 class="fw-bold">Selamat Datang, <?= $siswa_nama ?></h4>
        <p class="text-muted" style="margin-top:-10px;">ID Siswa: <?= $siswa_id ?></p>


        <div class="col-md-3">
            <div class="p-3 border rounded bg-white shadow-sm">
                <h5>Total Ekskul</h5>
                <p class="fs-4 fw-bold mb-0"><?= $totalEkskul ?></p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="p-3 border rounded bg-white shadow-sm">
                <h5>Pendaftaran Saya</h5>
                <p class="fs-4 fw-bold mb-0"><?= $totalPendaftaranSaya ?></p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="p-3 border rounded bg-white shadow-sm">
                <h5>Total Pendaftaran</h5>
                <p class="fs-4 fw-bold mb-0"><?= $totalPendaftaranAll ?></p>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="daftar_ekskul.php" class="btn btn-primary">Daftar Ekskul</a>
        <a href="riwayat.php" class="btn btn-success ms-2">Riwayat Pendaftaran</a>
    </div>
</div>

<?php include __DIR__ . '/../muat/footer.php'; ?>
