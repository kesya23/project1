<?php

require_once "app/Koneksi.php";
require_once "app/Dosen.php";

$koneksi = new Koneksi();
$obj = new Dosen($koneksi);

$id = $_GET['id'] ?? '';
$row = $obj->edit($id);

?>

<h2>Edit Dosen</h2>

<form action="dosen_proses.php?action=update" method="post">
    <input type="hidden" name="dosen_id" value="<?php echo htmlspecialchars((string) $row['dosen_id']); ?>">
    <div class="mb-3">
        <label for="dosen_nip" class="form-label">NIP</label>
        <input type="text" class="form-control" id="dosen_nip" name="dosen_nip" placeholder="NIP" value="<?php echo htmlspecialchars((string) $row['dosen_nip']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="dosen_nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="dosen_nama" name="dosen_nama" placeholder="Nama" value="<?php echo htmlspecialchars((string) $row['dosen_nama']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="dosen_golongan" class="form-label">Golongan</label>
        <input type="text" class="form-control" id="dosen_golongan" name="dosen_golongan" placeholder="Golongan" value="<?php echo htmlspecialchars((string) $row['dosen_golongan']); ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
</form>
