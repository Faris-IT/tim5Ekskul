<?php
// config/db.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // default Laragon
define('DB_PASS', '');          // kosong untuk Laragon default
define('DB_NAME', 'db_team5_ekskul');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
