<?php
$data = $db->getData("SELECT * FROM mahasiswa");
$no = 1;
?>
<a href="?f=mahasiswa&m=insert" class="btn btn-primary m-4">Tambah Data</a>
<div class="">
    <table class="table table-striped mt-3">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($data as $d): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d["nim"] ?></td>
                <td><?= $d["nama"] ?></td>
                <td><?= $d["alamat"] ?></td>
                <td>
                    <a href="?f=mahasiswa&m=detail&id=<?= $d["id_mahasiswa"]  ?>" class="btn btn-info">Details</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</div>