<?php
// siswa/daftar_form.php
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
$ekskul_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$errors = [];
$success = false;

// ambil data ekskul
$stmt = $mysqli->prepare("SELECT id, name, description FROM ekstrakurikuler WHERE id = ?");
$stmt->bind_param('i', $ekskul_id);
$stmt->execute();
$ek = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ek) {
    header('Location: daftar_ekskul.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alasan = trim($_POST['alasan'] ?? '');

    if (strlen($alasan) < 10) {
        $errors[] = "Alasan minimal 10 karakter.";
    }

    // cek duplikat
    if (empty($errors)) {
        $chk = $mysqli->prepare("SELECT id FROM pendaftaran WHERE siswa_id = ? AND ekskul_id = ?");
        $chk->bind_param('ii', $siswa_id, $ekskul_id);
        $chk->execute();
        $chk->store_result();
        if ($chk->num_rows > 0) {
            $errors[] = "Anda sudah terdaftar di ekskul ini.";
        }
        $chk->close();
    }

    if (empty($errors)) {
        $ins = $mysqli->prepare("INSERT INTO pendaftaran (siswa_id, ekskul_id, alasan) VALUES (?, ?, ?)");
        $ins->bind_param('iis', $siswa_id, $ekskul_id, $alasan);
        if ($ins->execute()) {
            $ins->close();
            header('Location: riwayat.php?msg=added');
            exit;
        } else {
            $errors[] = "Gagal mendaftar: " . $mysqli->error;
        }
    }
}

include __DIR__ . '/../muat/header.php';
?>

<main class="main-content">

  <div class="header">
    <h1>Daftar Ekskul: <?= htmlspecialchars($ek['name'] ?? '') ?></h1>
  </div>

  <div class="content-section">

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger" style="margin-bottom:20px;">
        <ul style="margin:0; padding-left:20px;">
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" class="styled-form">

      <label class="form-label">Nama Ekskul</label>
      <input class="form-control" value="<?= htmlspecialchars($ek['name'] ?? '') ?>" disabled>

      <label class="form-label" style="margin-top:15px;">Alasan Bergabung</label>
      <textarea name="alasan" class="form-control" rows="5" required minlength="10"><?= htmlspecialchars($_POST['alasan'] ?? '') ?></textarea>

      <div style="margin-top:20px;">
        <button class="action-button">Kirim Pendaftaran</button>
        <a href="daftar_ekskul.php" class="btn btn-secondary" style="margin-left:12px;">Batal</a>
      </div>
    </form>

  </div>
</main>

<?php include __DIR__ . '/../muat/footer.php'; ?>
