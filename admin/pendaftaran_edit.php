<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

// admin/pendaftaran_edit.php
require_once __DIR__ . '/../pengaturan/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header("Location: pendaftaran.php"); exit; }

$errors = [];

// ambil daftar siswa & ekskul
$siswa_q = $mysqli->query("SELECT id, nis, nama FROM siswa ORDER BY nama");
$ekskul_q = $mysqli->query("SELECT id, name FROM ekstrakurikuler ORDER BY name");

// ambil data existing
$stmt = $mysqli->prepare("SELECT siswa_id, ekskul_id, alasan FROM pendaftaran WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    $stmt->close();
    header("Location: pendaftaran.php");
    exit;
}
$data = $res->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = isset($_POST['siswa_id']) ? intval($_POST['siswa_id']) : 0;
    $ekskul_id = isset($_POST['ekskul_id']) ? intval($_POST['ekskul_id']) : 0;
    $alasan = trim($_POST['alasan'] ?? '');

    if ($siswa_id <= 0) $errors[] = "Pilih siswa.";
    if ($ekskul_id <= 0) $errors[] = "Pilih ekskul.";
    if (strlen($alasan) < 10) $errors[] = "Alasan minimal 10 karakter.";

    if (empty($errors)) {
        // cek duplikat selain id ini
        $check = $mysqli->prepare("SELECT id FROM pendaftaran WHERE siswa_id = ? AND ekskul_id = ? AND id != ?");
        $check->bind_param('iii', $siswa_id, $ekskul_id, $id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = "Siswa sudah terdaftar di ekskul ini (duplikat).";
        }
        $check->close();
    }

    if (empty($errors)) {
        $upd = $mysqli->prepare("UPDATE pendaftaran SET siswa_id = ?, ekskul_id = ?, alasan = ?, updated_at = NOW() WHERE id = ?");
        $upd->bind_param('iisi', $siswa_id, $ekskul_id, $alasan, $id);
        if ($upd->execute()) {
            header("Location: pendaftaran.php?msg=updated");
            exit;
        } else {
            if ($mysqli->errno === 1062) $errors[] = "Duplikat (constraint DB).";
            else $errors[] = "Gagal update: " . $mysqli->error;
        }
        $upd->close();
    }
} else {
    // prefill
    $siswa_id = $data['siswa_id'];
    $ekskul_id = $data['ekskul_id'];
    $alasan = $data['alasan'];
}

include __DIR__ . '/../muat/header.php';
?>

<h3>Edit Pendaftaran</h3>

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
    <label class="form-label">Alasan</label>
    <textarea name="alasan" class="form-control" rows="4" required minlength="10"><?= isset($alasan) ? htmlspecialchars($alasan) : '' ?></textarea>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="pendaftaran.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
