<h2>Input Dosen</h2>

<form action="dosen_proses.php?action=save" method="post">
    <div class="mb-3">
        <label for="dosen_nip" class="form-label">NIP</label>
        <input type="text" class="form-control" id="dosen_nip" name="dosen_nip" placeholder="NIP" required>
    </div>
    <div class="mb-3">
        <label for="dosen_nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="dosen_nama" name="dosen_nama" placeholder="Nama" required>
    </div>
    <div class="mb-3">
        <label for="dosen_golongan" class="form-label">Golongan</label>
        <input type="text" class="form-control" id="dosen_golongan" name="dosen_golongan" placeholder="Golongan" required>
    </div>
    <button type="submit" name="save" class="btn btn-primary">Simpan</button>
    <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
</form>
