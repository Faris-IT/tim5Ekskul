<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Hindari deprecated error dengan null coalesce
    $nis     = trim($_POST['nis'] ?? '');
    $name    = trim($_POST['name'] ?? '');
    $kelas   = trim($_POST['kelas'] ?? '');
    $tanggal = trim($_POST['tanggal_lahir'] ?? '');

    // VALIDASI WAJIB
    if ($nis === "" || $name === "" || $kelas === "" || $tanggal === "") {
        $errors[] = "Semua field wajib diisi, termasuk tanggal lahir.";
    }

    // Validasi NIS duplikat
    if (empty($errors)) {
        $check = $mysqli->prepare("SELECT id FROM siswa WHERE nis = ?");
        $check->bind_param('s', $nis);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = "NIS sudah digunakan siswa lain.";
        }
        $check->close();
    }

    // Simpan data jika aman
    if (empty($errors)) {

        $stmt = $mysqli->prepare(
            "INSERT INTO siswa (nis, nama, kelas, tanggal_lahir) 
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param('ssss', $nis, $name, $kelas, $tanggal);

        if ($stmt->execute()) {
            header("Location: siswa.php?msg=added");
            exit;
        } else {
            $errors[] = "Gagal menyimpan data siswa.";
        }

        $stmt->close();
    }
}

include __DIR__ . '/../muat/header.php';
?>

<h3>Tambah Siswa</h3>

<?php if ($errors): ?>
<div class="alert alert-danger">
  <ul>
    <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
  </ul>
</div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="text" name="nis" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Nama Siswa</label>
    <input type="text" name="name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Kelas</label>
    <input type="text" name="kelas" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" class="form-control" required>
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="siswa.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
