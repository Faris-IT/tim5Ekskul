<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}
// admin/ekskul_tambah.php
require_once __DIR__ . '/../pengaturan/db.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errors[] = "Nama ekskul tidak boleh kosong.";
    }

    if (empty($errors)) {
        $ins = $mysqli->prepare("INSERT INTO ekstrakurikuler (name, description) VALUES (?, ?)");
        $ins->bind_param('ss', $name, $description);
        if ($ins->execute()) {
            header("Location: ekskul.php?msg=added");
            exit;
        } else {
            $errors[] = "Gagal menyimpan: " . $mysqli->error;
        }
        $ins->close();
    }
}

include __DIR__ . '/../muat/header.php';
?>

<h3>Tambah Ekskul</h3>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
  </div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Nama Ekskul</label>
    <input type="text" name="name" class="form-control" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi (opsional)</label>
    <textarea name="description" class="form-control" rows="4"><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea>
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="ekskul.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
