<?php 
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $sql="SELECT * FROM mahasiswa WHERE id_mahasiswa=$id";
    $data=$db->getValue($sql);
}
?>

<h1>detail mahasiswa</h1>

<div>
    <table>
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
    </table>
</div>