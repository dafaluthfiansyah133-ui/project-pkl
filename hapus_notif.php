<?php
include 'koneksi.php';

mysqli_query($conn, "UPDATE notifikasi SET status='dibaca'");

header("Location: notifikasi.php");