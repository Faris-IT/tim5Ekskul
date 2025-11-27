<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

// admin/pendaftaran_tambah.php
require_once __DIR__ . '/../pengaturan/db.php';
$errors = [];

# ambil daftar siswa & ekskul
$siswa_q = $mysqli->query("SELECT id, nis, nama FROM siswa ORDER BY nama");
$ekskul_q = $mysqli->query("SELECT id, name FROM ekstrakurikuler ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = isset($_POST['siswa_id']) ? intval($_POST['siswa_id']) : 0;
    $ekskul_id = isset($_POST['ekskul_id']) ? intval($_POST['ekskul_id']) : 0;
    $alasan = trim($_POST['alasan'] ?? '');

    // Validasi
    if ($siswa_id <= 0) $errors[] = "Pilih siswa.";
    if ($ekskul_id <= 0) $errors[] = "Pilih ekskul.";
    if (strlen($alasan) < 10) $errors[] = "Alasan minimal 10 karakter.";

    // cek duplicate (aplikasi-level)
    if (empty($errors)) {
        $check = $mysqli->prepare("SELECT id FROM pendaftaran WHERE siswa_id = ? AND ekskul_id = ?");
        $check->bind_param('ii', $siswa_id, $ekskul_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = "Siswa sudah terdaftar di ekskul ini.";
        }
        $check->close();
    }

    // Insert
    if (empty($errors)) {
        $ins = $mysqli->prepare("INSERT INTO pendaftaran (siswa_id, ekskul_id, alasan) VALUES (?, ?, ?)");
        $ins->bind_param('iis', $siswa_id, $ekskul_id, $alasan);
        if ($ins->execute()) {
            header("Location: pendaftaran.php?msg=added");
            exit;
        } else {
            // jika DB unique constraint memicu
            if ($mysqli->errno === 1062) $errors[] = "Pendaftaran duplikat (constraint DB).";
            else $errors[] = "Gagal menyimpan: " . $mysqli->error;
        }
        $ins->close();
    }
}

include __DIR__ . '/../muat/header.php';
?>

<h3>Tambah Pendaftaran</h3>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
  </div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Pilih Siswa</label>
    <select name="siswa_id" class="form-select" required>
      <option value="">-- Pilih Siswa --</option>
      <?php
        // reset pointer jika form submit gagal dan kita ingin menandai selected (optional)
        $siswa_q->data_seek(0);
        while($s = $siswa_q->fetch_assoc()):
      ?>
        <option value="<?= $s['id'] ?>" <?= (isset($siswa_id) && $siswa_id == $s['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($s['nis'] . ' - ' . $s['nama']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Pilih Ekskul</label>
    <select name="ekskul_id" class="form-select" required>
      <option value="">-- Pilih Ekskul --</option>
      <?php
        $ekskul_q->data_seek(0);
        while($e = $ekskul_q->fetch_assoc()):
      ?>
        <option value="<?= $e['id'] ?>" <?= (isset($ekskul_id) && $ekskul_id == $e['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($e['name']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Alasan Bergabung</label>
    <textarea name="alasan" class="form-control" rows="4" required minlength="10"><?= isset($alasan) ? htmlspecialchars($alasan) : '' ?></textarea>
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="pendaftaran.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
