<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';
include __DIR__ . '/../muat/header.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

// Perbaikan kolom: s.nama DAN e.name
$sql = "SELECT p.id, p.alasan, p.created_at, p.updated_at,
               s.nis, s.nama AS siswa_name,
               e.name AS ekskul_name
        FROM pendaftaran p
        JOIN siswa s ON p.siswa_id = s.id
        JOIN ekstrakurikuler e ON p.ekskul_id = e.id";

if ($search !== '') {
    $sql .= " WHERE s.nis LIKE ? OR s.nama LIKE ? OR e.name LIKE ?";
    $stmt = $mysqli->prepare($sql);
    $like = "%{$search}%";
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query($sql);
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Data Pendaftaran</h3>
  <a href="pendaftaran_tambah.php" class="btn btn-primary">Tambah Pendaftaran</a>
</div>

<form method="get" class="mb-3">
  <div class="input-group">
    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Cari NIS / Nama / Ekskul">
    <button class="btn btn-outline-secondary">Cari</button>
  </div>
</form>

<table class="table table-striped">
  <thead>
    <tr><th>#</th><th>NIS</th><th>Siswa</th><th>Ekskul</th><th>Alasan</th><th>Waktu</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['nis'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['siswa_name'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['ekskul_name'] ?? '') ?></td>
      <td><?= nl2br(htmlspecialchars($row['alasan'] ?? '')) ?></td>
      <td><?= htmlspecialchars($row['created_at']) ?></td>
      <td>
        <a href="pendaftaran_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="pendaftaran_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus pendaftaran ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php
if (isset($stmt) && $stmt instanceof mysqli_stmt) $stmt->close();
include __DIR__ . '/../muat/footer.php';
