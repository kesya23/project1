<?php

require_once "app/Koneksi.php";
require_once "app/Matakuliah.php";

$koneksi = new Koneksi();
$obj = new Matakuliah($koneksi);

$id = $_GET['id'] ?? '';
$row = $obj->edit($id);

?>

<h2>Edit Matakuliah</h2>

<form action="matkul_proses.php?action=update" method="post">
    <input type="hidden" name="matkul_id" value="<?php echo htmlspecialchars((string) $row['matkul_id']); ?>">
    <div class="mb-3">
        <label for="matkul_kode" class="form-label">Kode</label>
        <input type="text" class="form-control" id="matkul_kode" name="matkul_kode" placeholder="Kode" value="<?php echo htmlspecialchars((string) $row['matkul_kode']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="matkul_nama" class="form-label">Nama Matakuliah</label>
        <input type="text" class="form-control" id="matkul_nama" name="matkul_nama" placeholder="Nama Matakuliah" value="<?php echo htmlspecialchars((string) $row['matkul_nama']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="matkul_sks" class="form-label">SKS</label>
        <input type="number" class="form-control" id="matkul_sks" name="matkul_sks" placeholder="SKS" value="<?php echo htmlspecialchars((string) $row['matkul_sks']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="matkul_semester" class="form-label">Semester</label>
        <input type="number" class="form-control" id="matkul_semester" name="matkul_semester" placeholder="Semester" value="<?php echo htmlspecialchars((string) $row['matkul_semester']); ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php?page=matkul" class="btn btn-secondary">Batal</a>
</form>
