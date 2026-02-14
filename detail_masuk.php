<?php
require 'function.php';

if (!isset($_GET['id'])) {
    header("Location: masuk.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM masuk WHERE idmasuk='$id'");
if (!$query) {
    die("Query error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);
if (!$data) {
    die("Data surat tidak ditemukan");
}
?>
    