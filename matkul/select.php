<?php
$data = $db->getData("SELECT * FROM matkul");
$no = 1;
?>
<a href="?f=matkul&m=insert" class="btn btn-primary m-4">Tambah Data</a>
<div class="">
    <table class="table table-striped mt-3">
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama MK</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($data as $d): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d["kode_mk"] ?></td>
                <td><?= $d["nama_mk"] ?></td>
                <td>
                    <a href="?f=matkul&m=detail&id=<?= $d["id_matkul"] ?>" class="btn btn-info">Details</a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</div>