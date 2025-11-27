<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: ../verif/login_siswa.php');
exit;
