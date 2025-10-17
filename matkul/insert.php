<!-- <div class="d-flex justify-content-center"> -->
<div class="mt-3">
        <!-- <div class="card-body"> -->

            <form action="" method="post">
                <div class="mb-3">
                    <label for="#kode_mk" class="form-label">kode_mk</label>
                    <input type="text" class="form-control" name="kode_mk" id="kode_mk" placeholder="masukan kode_mk" required>
                </div>
                <div class="mb-3">
                    <label for="#nama_mk" class="form-label">nama_mk</label>
                    <input type="text" class="form-control" name="nama_mk" id="nama_mk" placeholder="masukan nama_mk" required>
                </div>
                <div>
                    <input type="submit" class="btn btn-primary" name="simpan" value="Simpan">
                </div>
            </form>
        </div>
    <!-- </div>
</div> -->

<?php
if (isset($_POST["simpan"])) {
    $kode_mk = $_POST["kode_mk"];
    $nama_mk = $_POST["nama_mk"];
    // var_dump($_POST);
    $sql = "INSERT INTO matkul VALUES (NULL,'$kode_mk','$nama_mk')";
    $db->runQuery($sql);
    header("location:?f=matkul&m=select");
}
?>