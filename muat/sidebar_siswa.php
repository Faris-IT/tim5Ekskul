<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<ul class="sidebar-menu">

    <li>
        <a href="/siswa/dashboard.php" 
           class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>

    <li>
        <a href="/siswa/daftar_ekskul.php" 
           class="<?= $current_page == 'daftar_ekskul.php' ? 'active' : '' ?>">
            <i class="fas fa-list-alt"></i> Daftar Ekskul
        </a>
    </li>

    <li>
        <a href="/siswa/riwayat.php" 
           class="<?= $current_page == 'riwayat.php' ? 'active' : '' ?>">
            <i class="fas fa-history"></i> Riwayat Pendaftaran
        </a>
    </li>

    <li>
        <a href="/verif/logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </li>

</ul>
