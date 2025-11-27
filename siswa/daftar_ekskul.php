<?php
// siswa/daftar_ekskul.php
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

include __DIR__ . '/../muat/header.php';

// ambil daftar ekskul
$res = $mysqli->query("SELECT id, name, description FROM ekstrakurikuler ORDER BY name");
?>

<div class="container-fluid">

    <h1 class="mb-4">Daftar Ekskul</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Ekskul</th>
                        <th style="width:60%">Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $res->fetch_assoc()):
                        $ekskul_id = (int)$row['id'];

                        // cek apakah siswa sudah terdaftar di ekskul ini
                        $chk = $mysqli->prepare("SELECT id FROM pendaftaran WHERE siswa_id = ? AND ekskul_id = ?");
                        $chk->bind_param('ii', $siswa_id, $ekskul_id);
                        $chk->execute();
                        $chk->store_result();
                        $is_registered = $chk->num_rows > 0;
                        $chk->close();
                    ?>
                    <tr>
                        <td class="fw-semibold">
                            <?= htmlspecialchars($row['name'] ?? '') ?>
                        </td>

                        <td class="text-muted" style="white-space: pre-line;">
                            <?= htmlspecialchars($row['description'] ?? '') ?>
                        </td>

                        <td>
                            <?php if ($is_registered): ?>
                                <button class="btn btn-secondary btn-sm" disabled>
                                    Sudah Terdaftar
                                </button>
                            <?php else: ?>
                                <a href="daftar_form.php?id=<?= $ekskul_id ?>" 
                                   class="btn btn-primary btn-sm">
                                   Daftar
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<?php include __DIR__ . '/../muat/footer.php'; ?>
