<?php

require_once "app/Koneksi.php";
require_once "app/Dosen.php";

$koneksi = new Koneksi();
$obj = new Dosen($koneksi);

$rows = $obj->show();

?>

<h2>Dosen</h2>

<a href="index.php?page=dosen_input" class="btn btn-primary mb-2">Input Dosen Baru</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th><th>NIP</th><th>Nama</th><th>Golongan</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($rows as $row) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars((string) $row['dosen_nip']); ?></td>
                <td><?php echo htmlspecialchars((string) $row['dosen_nama']); ?></td>
                <td><?php echo htmlspecialchars((string) $row['dosen_golongan']); ?></td>
                <td>
                    <a href="index.php?page=dosen_edit&id=<?php echo $row['dosen_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="dosen_proses.php?action=delete&id=<?php echo $row['dosen_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
