<?php
// admin/dashboard.php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../verif/login_admin.php');
    exit;
}

require_once __DIR__ . '/../pengaturan/db.php';

// simple access control
if (empty($_SESSION['admin_id'])) {
    header('Location: ../veri/login_admin.php');
    exit;
}

include __DIR__ . '/../muat/header.php';

// counts
$countSiswa = $mysqli->query("SELECT COUNT(*) AS cnt FROM siswa")->fetch_assoc()['cnt'] ?? 0;
$countEkskul = $mysqli->query("SELECT COUNT(*) AS cnt FROM ekstrakurikuler")->fetch_assoc()['cnt'] ?? 0;
$countPendaftaran = $mysqli->query("SELECT COUNT(*) AS cnt FROM pendaftaran")->fetch_assoc()['cnt'] ?? 0;

// data chart: pendaftaran per ekskul (bar & pie)
$chart_labels = [];
$chart_values = [];
$res = $mysqli->query("SELECT e.name, COUNT(p.id) AS cnt
                       FROM ekstrakurikuler e
                       LEFT JOIN pendaftaran p ON e.id = p.ekskul_id
                       GROUP BY e.id ORDER BY cnt DESC");
while ($r = $res->fetch_assoc()) {
    $chart_labels[] = $r['name'];
    $chart_values[] = (int)$r['cnt'];
}
// untuk safety ke JSON
$labels_json = json_encode($chart_labels);
$values_json = json_encode($chart_values);
?>

<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Dashboard Admin</h3>
    <a href="admins.php" class="btn btn-outline-primary">Kelola Admin</a>
  </div>

  <div class="row g-3">
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h6>Total Siswa</h6>
          <h2><?= (int)$countSiswa ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h6>Total Ekskul</h6>
          <h2><?= (int)$countEkskul ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h6>Total Pendaftaran</h6>
          <h2><?= (int)$countPendaftaran ?></h2>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-md-7">
      <div class="card">
        <div class="card-header">Grafik Pendaftaran per Ekskul (Batang)</div>
        <div class="card-body">
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card">
        <div class="card-header">Proporsi Pendaftaran (Pie)</div>
        <div class="card-body">
          <canvas id="pieChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const labels = <?= $labels_json ?>;
  const data = <?= $values_json ?>;

  // Bar chart
  new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Jumlah Pendaftaran',
        data: data,
        backgroundColor: 'rgba(54, 162, 235, 0.6)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: { y: { beginAtZero: true, precision:0 } }
    }
  });

  // Pie chart
  new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
      labels: labels,
      datasets: [{
        label: 'Proporsi',
        data: data
      }]
    },
    options: { responsive: true }
  });
</script>

<?php include __DIR__ . '/../muat/footer.php'; ?>
