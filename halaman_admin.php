<?php
session_start();
if ($_SESSION['level'] != "admin") {
    header("Location: index.php");
}
?>

<h2>Dashboard Admin</h2>
<p>Selamat datang, Admin</p>
<a href="logout.php">Logout</a>
