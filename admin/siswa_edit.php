<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: siswa.php"); exit; }

$errors = [];

$stmt = $mysqli->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) { header("Location: siswa.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nis = trim($_POST['nis']);
    $name = trim($_POST['name']);
    $kelas = trim($_POST['kelas']);
    $tanggal = trim($_POST['tanggal_lahir']);

    if ($nis === "" || $name === "") {
        $errors[] = "NIS dan Nama wajib diisi.";
    }

    // cek NIS lain
    $check = $mysqli->prepare("SELECT id FROM siswa WHERE nis = ? AND id != ?");
    $check->bind_param('si', $nis, $id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $errors[] = "NIS sudah digunakan siswa lain.";
    }
    $check->close();

    if (empty($errors)) {
        $upd = $mysqli->prepare("UPDATE siswa SET nis=?, nama=?, kelas=?, tanggal_lahir=? WHERE id=?");
        $upd->bind_param('ssssi', $nis, $name, $kelas, $tanggal, $id);

        if ($upd->execute()) {
            header("Location: siswa.php?msg=updated");
            exit;
        } else {
            $errors[] = "Gagal memperbarui data siswa.";
        }
        $upd->close();
    }
}

include __DIR__ . '/../muat/header.php';
?>

<h3>Edit Siswa</h3>

<?php if ($errors): ?>
<div class="alert alert-danger">
  <ul><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
</div>
<?php endif; ?>

<form method="post">

  <div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="text" name="nis" class="form-control" value="<?=$data['nis']?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control" value="<?=$data['nama']?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Kelas</label>
    <input type="text" name="kelas" class="form-control" value="<?=$data['kelas']?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" class="form-control" value="<?=$data['tanggal_lahir']?>">
  </div>

  <button class="btn btn-success">Update</button>
  <a href="siswa.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
