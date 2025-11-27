<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}
// admin/ekskul_edit.php
require_once __DIR__ . '/../pengaturan/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header("Location: ekskul.php"); exit; }

$errors = [];
$stmt = $mysqli->prepare("SELECT * FROM ekstrakurikuler WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) { header("Location: ekskul.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') $errors[] = "Nama ekskul wajib diisi.";

    if (empty($errors)) {
        $upd = $mysqli->prepare("UPDATE ekstrakurikuler SET name = ?, description = ? WHERE id = ?");
        $upd->bind_param('ssi', $name, $description, $id);
        if ($upd->execute()) {
            header("Location: ekskul.php?msg=updated");
            exit;
        } else {
            $errors[] = "Gagal update: " . $mysqli->error;
        }
        $upd->close();
    }
}

include __DIR__ . '/../muat/header.php';
?>

<h3>Edit Ekskul</h3>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
  </div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Nama Ekskul</label>
    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($data['description']) ?></textarea>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="ekskul.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
