<?php
// admin/admins.php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../verif/login_admin.php'); exit; }
include __DIR__ . '/../muat/header.php';

// search + pagination
$search = trim($_GET['q'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
$types = '';
if ($search !== '') {
    $where = "WHERE username LIKE ? OR fullname LIKE ?";
    $like = "%{$search}%";
    $params = [$like, $like];
    $types = 'ss';
}

// total count
if ($where) {
    $stmt = $mysqli->prepare("SELECT COUNT(*) AS cnt FROM admin_users $where");
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['cnt'] ?? 0;
    $stmt->close();
} else {
    $total = $mysqli->query("SELECT COUNT(*) AS cnt FROM admin_users")->fetch_assoc()['cnt'] ?? 0;
}

$totalPages = max(1, ceil($total / $perPage));

// fetch page
if ($where) {
    $sql = "SELECT id, username, fullname, created_at FROM admin_users $where ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $mysqli->prepare($sql);
    // bind dynamic: types + ii for limit/offset
    // gabungkan parameter LIKE + pagination
    $allParams = array_merge($params, [$perPage, $offset]);
    $allTypes  = $types . 'ii';

    // gunakan unpack satu kali
    $stmt->bind_param($allTypes, ...$allParams);

    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query("SELECT id, username, fullname, created_at FROM admin_users ORDER BY id DESC LIMIT $perPage OFFSET $offset");
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Kelola Admin</h3>
  <a href="admin_tambah.php" class="btn btn-primary">Tambah Admin</a>
</div>

<form method="get" class="mb-3">
  <div class="input-group">
    <input name="q" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Cari username atau nama">
    <button class="btn btn-outline-secondary">Cari</button>
  </div>
</form>

<table class="table table-striped">
  <thead><tr><th>#</th><th>Username</th><th>Nama Lengkap</th><th>Dibuat</th><th>Aksi</th></tr></thead>
  <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td><?= htmlspecialchars($row['fullname']) ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
          <a href="admin_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
          <?php if ($row['id'] != $_SESSION['admin_id']): ?>
            <a href="admin_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus admin ini?')">Hapus</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<!-- pagination -->
<nav>
  <ul class="pagination">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <li class="page-item <?= $p == $page ? 'active' : '' ?>">
        <a class="page-link" href="?q=<?= urlencode($search) ?>&page=<?= $p ?>"><?= $p ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>

<?php include __DIR__ . '/../muat/footer.php'; ?>
