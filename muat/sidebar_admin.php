<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<ul class="sidebar-menu">
    <li><a href="/admin/dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
        <i class="fas fa-tachometer-alt"></i> Dashboard</a></li>

    <li><a href="/admin/siswa.php" class="<?= $current_page == 'siswa.php' ? 'active' : '' ?>">
        <i class="fas fa-users"></i> Data Siswa</a></li>

    <li><a href="/admin/ekskul.php" class="<?= $current_page == 'ekskul.php' ? 'active' : '' ?>">
        <i class="fas fa-running"></i> Data Ekskul</a></li>

    <li><a href="/admin/pendaftaran.php" class="<?= $current_page == 'pendaftaran.php' ? 'active' : '' ?>">
        <i class="fas fa-clipboard-list"></i> Pendaftaran</a></li>

    <li><a href="/verif/logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout</a></li>
</ul>
