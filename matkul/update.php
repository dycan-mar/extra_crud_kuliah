<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM matkul WHERE id_matkul=$id";
    $data = $db->getValue($sql);
}
?>

<div class="mt-3">
    <form action="" method="post">
        <div class="mb-3">
            <label for="#kode_mk" class="form-label">kode_mk</label>
            <input type="text" class="form-control" name="kode_mk" id="kode_mk" value="<?= $data["kode_mk"] ?>" placeholder="masukan kode_mk" required>
        </div>
        <div class="mb-3">
            <label for="#nama_mk" class="form-label">Nama nama_mk</label>
            <input type="text" class="form-control" name="nama_mk" id="nama_mk" value="<?= $data["nama_mk"] ?>" placeholder="masukan  nama_mk" required>
        </div>
        <div>
            <input type="submit" class="btn btn-primary" name="simpan" value="Simpan">
        </div>
    </form>
</div>

<?php
if (isset($_POST["simpan"])) {
    $kode_mk = $_POST["kode_mk"];
    $matkul = $_POST["nama_mk"];
    // var_dump($_POST);
    $sql = "UPDATE matkul SET kode_mk='$kode_mk',nama_mk='$matkul' WHERE id_matkul='$id'";
    $db->runQuery($sql);
    header("location:?f=matkul&m=select");
}
?>