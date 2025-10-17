<!-- <div class="d-flex justify-content-center"> -->
    <div class="mt-3">
        <!-- <div class="card-body"> -->

            <form action="" method="post">
                <div class="mb-3">
                    <label for="#nim" class="form-label">NIM</label>
                    <input type="number" class="form-control" name="nim" id="nim" placeholder="masukan nim" required>
                </div>
                <div class="mb-3">
                    <label for="#mahasiswa" class="form-label">Nama Mahasiswa</label>
                    <input type="text" class="form-control" name="mahasiswa" id="mahasiswa" placeholder="masukan nama mahasiswa" required>
                </div>
                <div class="mb-3">
                    <label for="#alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" name="alamat" id="alamat" placeholder="masukan alamat" required>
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
    $nim = $_POST["nim"];
    $mahasiswa = $_POST["mahasiswa"];
    $alamat = $_POST["alamat"];
    // var_dump($_POST);
    $sql = "INSERT INTO mahasiswa VALUES (NULL,'$nim','$mahasiswa','$alamat')";
    $db->runQuery($sql);
    header("location:?f=mahasiswa&m=select");
}
?>