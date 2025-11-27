    <?php
    session_start();
    require_once __DIR__ . '/../pengaturan/db.php';
    include __DIR__ . '/../muat/header_login.php';

    // jika sudah login
    if (!empty($_SESSION['siswa_id'])) {
        header('Location: ../siswa/dashboard.php');
        exit;
    }

    $errors = [];
    $nis = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nis = trim($_POST['nis'] ?? '');
        $tanggal_lahir_input = trim($_POST['password'] ?? ''); // password = tanggal lahir format DD/MM/YYYY

        if ($nis === '' || $tanggal_lahir_input === '') {
            $errors[] = "NIS dan Tanggal Lahir wajib diisi.";
        } else {

            // Cek NIS
            $stmt = $mysqli->prepare("SELECT id, nis, nama, tanggal_lahir FROM siswa WHERE nis = ?");
            $stmt->bind_param('s', $nis);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();

                // Ubah input DD/MM/YYYY → YYYY-MM-DD
                $tanggal_lahir_input = str_replace('/', '-', $tanggal_lahir_input);
                $tanggal_lahir_input = date('Y-m-d', strtotime($tanggal_lahir_input));

                // Cocokkan dengan data database
                if ($tanggal_lahir_input === $row['tanggal_lahir']) {

                    session_regenerate_id(true);
                    $_SESSION['siswa_id'] = $row['id'];
                    $_SESSION['siswa_nama'] = $row['nama'];

                    // Role
                    $_SESSION['role'] = 'siswa';

                    header('Location: ../siswa/dashboard.php');
                    exit;

                } else {
                    $errors[] = "Tanggal lahir tidak sesuai.";
                }

            } else {
                $errors[] = "NIS tidak ditemukan.";
            }

            $stmt->close();
        }
    }

    ?>

    <!-- ====== DESAIN LOGIN SISWA ====== -->
    <div class="login-wrapper">
    <div class="login-card">
        <div class="login-left">
        <h1 class="brand">E-Ekskul</h1>
        <p>Selamat datang di E-Ekskul</p>
        </div>

        <div class="login-right">
        <h3>Login Siswa</h3>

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
            <label class="form-label">NIS</label>
            <input name="nis" class="form-control" value="<?= htmlspecialchars($nis) ?>">
            </div>

            <div class="mb-3">
            <label class="form-label">Tanggal Lahir (YYYY-DD-MM)</label>
            <input name="password" type="text" placeholder="Contoh: 2007(tahun)-12(tanggal)-08(bulan)" class="form-control">
            </div>

            <button class="btn btn-primary w-100">Login</button>

            <div class="text-center mt-3">
            <small>Anda admin? <a href="../verif/login_admin.php">Login admin</a></small>
            </div>
        </form>
        </div>
    </div>
    </div>

    <style>
    /* ====== Style login sesuai desainmu ====== */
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
