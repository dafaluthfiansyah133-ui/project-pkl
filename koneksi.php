<?php
$conn = mysqli_connect("localhost","root","","project");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
