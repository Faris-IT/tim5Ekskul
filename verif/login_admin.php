<?php
session_start();
require_once __DIR__ . '/../pengaturan/db.php';
include __DIR__ . '/../muat/header_login.php';

// jika sudah login
if (!empty($_SESSION['admin_id'])) {
    header('Location: ../admin/dashboard.php');
    exit;
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errors[] = "Username dan password wajib diisi.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, username, fullname, password FROM admin_users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if ($password === $row['password']) {   // tanpa hash
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_username'] = $row['username'];
                $_SESSION['admin_fullname'] = $row['fullname'];

                // Role
                $_SESSION['role'] = 'admin';

                header('Location: ../admin/dashboard.php');
                exit;
            } else {
                $errors[] = "Password salah.";
            }
        } else {
            $errors[] = "Username tidak ditemukan.";
        }
        $stmt->close();
    }
}
?>

<!-- ======================= DESAIN LOGIN ======================= -->
<div class="login-wrapper">
  <div class="login-card">

    <!-- Bagian kiri -->
    <div class="login-left">
      <h1 class="brand">E-Ekskul</h1>
      <p>Selamat datang di E-Ekskul</p>
    </div>

    <!-- Bagian kanan -->
    <div class="login-right">
      <h3>Login Admin</h3>

      <?php if ($errors): ?>
        <div class="alert alert-danger mt-2">
          <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" class="mt-3">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input name="username" class="form-control" value="<?= htmlspecialchars($username) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input name="password" type="password" class="form-control">
        </div>

        <button class="btn btn-primary w-100">Login</button>

        <div class="text-center mt-3">
          <small>Bukan admin? <a href="../verif/login_siswa.php">Login siswa</a></small>
        </div>
      </form>
    </div>

  </div>
</div>

<!-- ======================= STYLE LOGIN ======================= -->
<style>
.login-wrapper {
  width: 100%;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #007bff, #24c6dc);
}

.login-card {
  width: 850px;
  height: 430px;
  background: white;
  border-radius: 15px;
  display: flex;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.login-left {
  width: 45%;
  background: #2c2f48;
  color: white;
  padding: 40px 30px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.login-left .brand {
  font-size: 32px;
  font-weight: 700;
}

.login-right {
  width: 55%;
  padding: 40px 35px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}
</style>

<?php include __DIR__ . '/../muat/footer.php'; ?>
