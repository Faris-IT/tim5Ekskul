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

include __DIR__ . '/../muat/header.php';

$errors = [];
$username = '';
$fullname = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $fullname  = trim($_POST['fullname'] ?? '');
    $password  = trim($_POST['password'] ?? '');
    $password2 = trim($_POST['password2'] ?? '');

    if ($username === '' || $fullname === '' || $password === '') {
        $errors[] = "Semua field wajib diisi.";
    }

    if ($password !== $password2) {
        $errors[] = "Password tidak cocok.";
    }

    // cek username
    $stmt = $mysqli->prepare("SELECT id FROM admin_users WHERE username=?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $errors[] = "Username sudah digunakan.";
    }
    $stmt->close();

    if (empty($errors)) {
        $ins = $mysqli->prepare("INSERT INTO admin_users (username, fullname, password) VALUES (?, ?, ?)");
        $ins->bind_param('sss', $username, $fullname, $password);

        if ($ins->execute()) {
            header("Location: admins.php?msg=added");
            exit;
        } else {
            $errors[] = "Gagal menambah admin.";
        }
        $ins->close();
    }
}
?>

<h3>Tambah Admin</h3>

<?php if ($errors): ?>
<div class="alert alert-danger">
  <ul>
    <?php foreach ($errors as $err) echo "<li>$err</li>"; ?>
  </ul>
</div>
<?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input name="username" class="form-control" value="<?= htmlspecialchars($username) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input name="fullname" class="form-control" value="<?= htmlspecialchars($fullname) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <input name="password" type="text" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Ulangi Password</label>
    <input name="password2" type="text" class="form-control">
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="admins.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../muat/footer.php'; ?>
