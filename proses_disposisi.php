<?php
require 'function.php';

$id_surat = $_POST['id_surat'];
$disposisi_surat = $_POST['disposisi_surat'];
$disposisi_pimpinan = $_POST['disposisi_pimpinan'];
$tujuan_disposisi = $_POST['tujuan_disposisi'];
$catatan_disposisi = $_POST['catatan_disposisi'];
$status_penyelesaian = $_POST['status_penyelesaian'];

mysqli_query($conn, "INSERT INTO disposisi 
(id_surat, disposisi_surat, disposisi_pimpinan, tujuan_disposisi, catatan_disposisi, status_penyelesaian)
VALUES 
('$id_surat','$disposisi_surat','$disposisi_pimpinan','$tujuan_disposisi','$catatan_disposisi','$status_penyelesaian')");

header("Location: masuk.php");
