<form action="proses_disposisi.php" method="POST">
    
    <input type="hidden" name="id_surat" value="<?= $id_surat; ?>">

    <div class="mb-3">
        <label>Disposisi Surat</label>
        <input type="text" name="disposisi_surat" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Disposisi Pimpinan</label>
        <input type="text" name="disposisi_pimpinan" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tujuan Disposisi</label>
        <input type="text" name="tujuan_disposisi" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Catatan Disposisi</label>
        <textarea name="catatan_disposisi" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Status Penyelesaian</label>
        <select name="status_penyelesaian" class="form-control">
            <option value="Belum Diproses">Belum Diproses</option>
            <option value="Diproses">Diproses</option>
            <option value="Selesai">Selesai</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Simpan Disposisi
    </button>
</form>
