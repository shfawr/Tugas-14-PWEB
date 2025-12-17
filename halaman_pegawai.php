<?php
session_start();
if ($_SESSION['level'] != "pegawai") {
    header("Location: index.php");
}
?>

<h2>Dashboard Pegawai</h2>
<p>Selamat datang, Pegawai</p>
<a href="logout.php">Logout</a>
