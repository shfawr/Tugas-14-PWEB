<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,
    "SELECT * FROM user 
     WHERE username='$username' AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['level'] = $data['level'];

    if ($data['level'] == "admin") {
        header("Location: halaman_admin.php");
    } elseif ($data['level'] == "pegawai") {
        header("Location: halaman_pegawai.php");
    } elseif ($data['level'] == "pengurus") {
        header("Location: halaman_pengurus.php");
    }
} else {
    echo "Login gagal. <a href='index.php'>Coba lagi</a>";
}
