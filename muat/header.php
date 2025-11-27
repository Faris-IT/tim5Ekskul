<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>E-Ekskul</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
      body {
          font-family: 'Poppins', sans-serif;
          background-color: #f4f7f6;
          margin: 0;
      }

      /* ================= SIDEBAR (AMAN, TIDAK DIUBAH) ================= */
      .sidebar {
          background-color: #5a7d9a;
          width: 250px;
          min-height: 100vh;
          color: white;
          padding: 20px 0;
          position: fixed;
          left: 0;
          top: 0;
      }

      .sidebar-header {
          text-align: center;
          font-size: 1.5em;
          font-weight: 600;
          margin-bottom: 20px;
      }

      .sidebar-menu a {
          padding: 12px 25px;
          display: flex;
          align-items: center;
          color: white;
          text-decoration: none;
          transition: 0.2s;
          border-left: 4px solid transparent;
      }

      .sidebar-menu a:hover,
      .sidebar-menu a.active {
          background: rgba(255,255,255,0.15);
          border-left: 4px solid #6ee7b7;
      }

      .sidebar-menu a i {
          margin-right: 12px;
      }

      /* =================== MAIN CONTENT (BOOTSTRAP FIX) =================== */

      .main-wrapper {
          margin-left: 250px; /* agar tidak tertutup sidebar */
          padding: 30px;
      }

      .page-title {
          font-size: 26px;
          font-weight: 600;
          margin-bottom: 20px;
      }

      .card {
          border-radius: 10px;
          box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      }

      table thead {
          background: #fafafa;
          font-weight: 600;
      }

  </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-header">E-Ekskul</div>

    <?php 
    // Cek role user untuk menentukan sidebar mana yang dipakai
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        include __DIR__.'/sidebar_admin.php';
    } else {
        include __DIR__.'/sidebar_siswa.php';
    }
    ?>
</aside>


<!-- MAIN CONTENT -->
<div class="main-wrapper">
