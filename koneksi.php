<?php
$host ="localhost";
$user ="root";
$pass ="";
$db ="testimoni1";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("koneksi gagal: " . mysqli_connect_error());
}
?>