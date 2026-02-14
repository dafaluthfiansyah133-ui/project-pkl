<?php
require '../../function.php';

if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE masuk 
    SET deleted_at = NULL
    WHERE idmasuk = '$id'
");

header("Location: agenda_terhapus.php");
exit;
