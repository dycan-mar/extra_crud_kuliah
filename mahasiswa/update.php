<?php 
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $sql="SELECT * FROM mahasiswa WHERE id_mahasiswa=$id";
    $data=$db->getValue($sql);
}
?>

<div class="mt-3">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="#nim" class="form-label">NIM</label>
                    <input type="number" class="form-control" name="nim" id="nim" value="<?= $data["nim"] ?>" placeholder="masukan nim" required>
                </div>
                <div class="mb-3">
                    <label for="#mahasiswa" class="form-label">Nama Mahasiswa</label>
                    <input type="text" class="form-control" name="mahasiswa" id="mahasiswa" value="<?= $data["nama"] ?>" placeholder="masukan nama mahasiswa" required>
                </div>
                <div class="mb-3">
                    <label for="#alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" name="alamat" id="alamat" value="<?= $data["alamat"] ?>" placeholder="masukan alamat" required>
                </div>
                <div>
                    <input type="submit" class="btn btn-primary" name="simpan" value="Simpan">
                </div>
            </form>
        </div>

<?php
if (isset($_POST["simpan"])) {
    $nim = $_POST["nim"];
    $mahasiswa = $_POST["mahasiswa"];
    $alamat = $_POST["alamat"];
    // var_dump($_POST);
    $sql = "UPDATE mahasiswa SET nim='$nim',nama='$mahasiswa',alamat='$alamat' WHERE id_mahasiswa='$id'";
    $db->runQuery($sql);
    header("location:?f=mahasiswa&m=select");
}
?>