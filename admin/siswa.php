<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';
include __DIR__ . '/../muat/header.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT * FROM siswa";
if ($search !== '') {
    $sql .= " WHERE nis LIKE ? OR name LIKE ? OR kelas LIKE ?";
    $stmt = $mysqli->prepare($sql);
    $like = "%{$search}%";
    $stmt->bind_param('sss', $like, $like, $like);
} else {
    $stmt = $mysqli->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Siswa</h3>
    <a href="siswa_tambah.php" class="btn btn-primary">Tambah Siswa</a>
</div>

<form method="get" class="mb-3">
  <div class="input-group">
    <input type="text" name="q" class="form-control" value="<?=htmlspecialchars($search)?>" placeholder="Cari NIS / Nama / Kelas">
    <button class="btn btn-outline-secondary">Cari</button>
  </div>
</form>

<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>NIS</th>
      <th>Nama</th>
      <th>Kelas</th>
      <th>Tanggal Lahir</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['nis']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['kelas']) ?></td>
        <td><?= $row['tanggal_lahir'] ?></td>
        <td>
          <a href="siswa_edit.php?id=<?=$row['id']?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="siswa_delete.php?id=<?=$row['id']?>" onclick="return confirm('Hapus siswa ini?')" class="btn btn-sm btn-danger">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../muat/footer.php'; ?>
