<?php 
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $sql="SELECT * FROM mahasiswa WHERE id_mahasiswa=$id";
    $data=$db->getValue($sql);
}
?>

<h3 class="mt-3">detail mahasiswa</h3>

<div>
    <table class="table">
        <tr>
            <td>NIM</td>
            <td>:</td>
            <td><?= $data["nim"] ?></td>
        </tr>
        <tr>
            <td>Nama Mahasiwa</td>
            <td>:</td>
            <td><?= $data["nama"] ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td><?= $data["alamat"] ?> </td>
        </tr>
        <tr>
            <td colspan="3" class="d-flex gap-2">
                <a class="btn btn-sm btn-warning " href="?f=mahasiswa&m=update&id=<?= $data["id_mahasiswa"] ?>">Ubah</a>
                <form action="" method="post">
                    <input type="submit" class="btn btn-sm btn-danger" value="Hapus" name="hapus">
                </form>
            </td>
        </tr>
    </table>
</div>

<?php 
if(isset($_POST["hapus"])){
    $sql="DELETE FROM mahasiswa WHERE id_mahasiswa =$id";
    // echo $sql;
    $db->runQuery($sql);
    header("location:?f=mahasiswa&m=select");
}
?>