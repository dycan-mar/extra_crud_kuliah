<?php 
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $sql="SELECT * FROM matkul WHERE id_matkul=$id";
    $data=$db->getValue($sql);
}
?>

<h3 class="mt-3">Detail Mata Kuliah</h3>

<div>
    <table class="table">
        <tr>
            <td>Kode MK</td>
            <td>:</td>
            <td><?= $data["kode_mk"] ?></td>
        </tr>
        <tr>
            <td>Nama Mahasiwa</td>
            <td>:</td>
            <td><?= $data["nama_mk"] ?></td>
        </tr>
        <tr>
            <td colspan="3" class="d-flex gap-2">
                <a class="btn btn-sm btn-warning " href="?f=matkul&m=update&id=<?= $data["id_matkul"] ?>">Ubah</a>
                <form action="" method="post">
                    <input type="submit" class="btn btn-sm btn-danger" value="Hapus" name="hapus">
                </form>
            </td>
        </tr>
    </table>
</div>

<?php 
if(isset($_POST["hapus"])){
    $sql="DELETE FROM matkul WHERE id_matkul =$id";
    // echo $sql;
    $db->runQuery($sql);
    header("location:?f=matkul&m=select");
}
?>