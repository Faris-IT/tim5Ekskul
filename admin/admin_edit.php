<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ../verif/login_admin.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);

$stmt = $mysqli->prepare("SELECT * FROM admin_users WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: admins.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password2 = trim($_POST['password2'] ?? '');

    if ($fullname === '') {
        $errors[] = "Nama lengkap wajib diisi.";
    }

    if ($password !== '' && $password !== $password2) {
        $errors[] = "Password tidak cocok.";
    }

    if (empty($errors)) {
        if ($password !== '') {
            $stmt = $mysqli->prepare("UPDATE admin_users SET fullname=?, password=? WHERE id=?");
            $stmt->bind_param('ssi', $fullname, $password, $id);
        } else {
            $stmt = $mysqli->prepare("UPDATE admin_users SET fullname=? WHERE id=?");
            $stmt->bind_param('si', $fullname, $id);
        }

        $stmt->execute();
        $stmt->close();

        header("Location: admins.php?msg=updated");
        exit;
    }
}

include __DIR__ . '/../muat/header.php';
?>

<h3>Edit Admin: <?= htmlspecialchars($data['username']) ?></h3>

<?php if ($errors): ?>
<div class="alert alert-danger">
  <ul>
    <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
  </ul>
</div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input class="form-control" value="<?= htmlspecialchars($data['username']) ?>" disabled>
  </div>

  <div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input name="fullname" class="form-control" value="<?= htmlspecialchars($data['fullname']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Password Baru (opsional)</label>
    <input name="password" type="text" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Ulangi Password</label>
    <input name="password2" type="text" class="form-control">
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="admins.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
