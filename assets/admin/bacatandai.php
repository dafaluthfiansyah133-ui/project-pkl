<?php
require '../../function.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "UPDATE masuk SET status_baca = 1 WHERE idmasuk = '$id'");
    header("Location: notif_admin.php");
}
?>