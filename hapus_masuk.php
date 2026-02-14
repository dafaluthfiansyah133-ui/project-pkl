<?php
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM masuk WHERE idmasuk='$id'");

header("Location: arsip_masuk.php");
