<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}
// admin/ekskul.php
require_once __DIR__ . '/../pengaturan/db.php';
include __DIR__ . '/../muat/header.php';

// optional search
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($search !== '') {
    $sql = "SELECT * FROM ekstrakurikuler WHERE name LIKE ? OR description LIKE ? ORDER BY id DESC";
    $stmt = $mysqli->prepare($sql);
    $like = "%{$search}%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query("SELECT * FROM ekstrakurikuler ORDER BY id DESC");
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Data Ekstrakurikuler</h3>
  <a href="ekskul_tambah.php" class="btn btn-primary">Tambah Ekskul</a>
</div>

<form method="get" class="mb-3">
  <div class="input-group">
    <input type="text" name="q" value="<?=htmlspecialchars($search)?>" class="form-control" placeholder="Cari nama atau deskripsi ekskul">
    <button class="btn btn-outline-secondary">Cari</button>
  </div>
</form>

<table class="table table-striped">
  <thead>
    <tr><th>#</th><th>Nama Ekskul</th><th>Deskripsi</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= nl2br(htmlspecialchars($row['description'] ?? '')) ?></td>
      <td>
        <a href="ekskul_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="ekskul_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus ekskul ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php
if (isset($stmt) && $stmt instanceof mysqli_stmt) $stmt->close();
include __DIR__ . '/../muat/footer.php';
