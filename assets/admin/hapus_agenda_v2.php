<?php
require '../../function.php';

if (!isset($_SESSION['log']) || $_SESSION['role'] !== 'admin') {
    exit('Akses ditolak');
}

$id   = (int)($_POST['id'] ?? 0);
$tipe = $_POST['tipe'] ?? '';

if(!$id || !$tipe) exit('Data tidak valid');

if($tipe==='Masuk'){
    mysqli_query($conn,"
        UPDATE masuk 
        SET deleted_at = NOW() 
        WHERE idmasuk = $id
    ");
}else{
    mysqli_query($conn,"
        DELETE FROM keluar 
        WHERE idkeluar = $id
    ");
}

echo 'OK';
