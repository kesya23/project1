<?php

require_once "app/Koneksi.php";
require_once "app/Matakuliah.php";

$koneksi = new Koneksi();
$obj = new Matakuliah($koneksi);

$rows = $obj->show();

?>

<h2>Matakuliah</h2>

<a href="index.php?page=matkul_input" class="btn btn-primary mb-2">Input Matakuliah Baru</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th><th>Kode</th><th>Nama Matakuliah</th><th>SKS</th><th>Semester</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($rows as $row) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars((string) $row['matkul_kode']); ?></td>
                <td><?php echo htmlspecialchars((string) $row['matkul_nama']); ?></td>
                <td><?php echo htmlspecialchars((string) $row['matkul_sks']); ?></td>
                <td><?php echo htmlspecialchars((string) $row['matkul_semester']); ?></td>
                <td>
                    <a href="index.php?page=matkul_edit&id=<?php echo $row['matkul_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="matkul_proses.php?action=delete&id=<?php echo $row['matkul_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
