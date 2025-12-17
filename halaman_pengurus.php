<?php
session_start();
if ($_SESSION['level'] != "pengurus") {
    header("Location: index.php");
}
?>

<h2>Dashboard Pengurus</h2>
<p>Selamat datang, Pengurus</p>
<a href="logout.php">Logout</a>
