<?php
// siswa/riwayat.php
session_start();
require_once __DIR__ . '/../pengaturan/db.php';

if ($_SESSION['role'] !== 'siswa') {
    header('Location: ../login_siswa.php');
    exit;
}

if (empty($_SESSION['siswa_id'])) {
    header('Location: ../verif/login_siswa.php');
    exit;
}

$siswa_id = intval($_SESSION['siswa_id']);

// handle delete pendaftaran
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    $del_id = intval($_GET['id']);

    $chk = $mysqli->prepare("SELECT id FROM pendaftaran WHERE id = ? AND siswa_id = ?");
    $chk->bind_param('ii', $del_id, $siswa_id);
    $chk->execute();
    $chk->store_result();

    if ($chk->num_rows > 0) {
        $del = $mysqli->prepare("DELETE FROM pendaftaran WHERE id = ?");
        $del->bind_param('i', $del_id);
        $del->execute();
        $del->close();
        header('Location: riwayat.php?msg=deleted');
        exit;
    }
    $chk->close();
}

// ambil riwayat pendaftaran siswa
$stmt = $mysqli->prepare("
    SELECT p.id, p.alasan, p.created_at, e.name AS ekskul_name
    FROM pendaftaran p
    JOIN ekstrakurikuler e ON p.ekskul_id = e.id
    WHERE p.siswa_id = ?
    ORDER BY p.created_at DESC
");
$stmt->bind_param('i', $siswa_id);
$stmt->execute();
$result = $stmt->get_result();

include __DIR__ . '/../muat/header.php';
?>

<main class="main-content">

    <div class="header">
        <h1>Riwayat Pendaftaran</h1>
    </div>

    <div class="content-section">

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'added'): ?>
            <div class="alert alert-success">Pendaftaran berhasil dikirim.</div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success">Pendaftaran berhasil dihapus.</div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Ekskul</th>
                    <th>Alasan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['ekskul_name'] ?? '') ?></td>

                    <td class="alasan">
                        <?= nl2br(htmlspecialchars($row['alasan'] ?? '')) ?>
                    </td>

                    <td><?= htmlspecialchars($row['created_at'] ?? '') ?></td>

                    <td>
                        <a href="riwayat.php?action=delete&id=<?= intval($row['id']) ?>"
                           class="btn-delete"
                           onclick="return confirm('Hapus pendaftaran ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    </div>

</main>

<?php 
include __DIR__ . '/../muat/footer.php';
$stmt->close();
?>
