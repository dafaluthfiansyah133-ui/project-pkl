<?php
require 'function.php';

if (isset($_POST['hapus'])) {

    if (!isset($_POST['id_surat'])) {
        echo "<script>
            alert('Pilih data terlebih dahulu!');
            window.location='arsip_masuk.php';
        </script>";
        exit;
    }

    $ids = $_POST['id_surat']; // array

    // ubah array ke string: 1,2,3
    $id_string = implode(',', $ids);

    $query = mysqli_query($conn,
        "DELETE FROM surat_masuk WHERE id_surat IN ($id_string)"
    );

    if ($query) {
        echo "<script>
            alert('Data berhasil dihapus');
            window.location='arsip_masuk.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data');
            window.location='arsip_masuk.php';
        </script>";
    }
}
