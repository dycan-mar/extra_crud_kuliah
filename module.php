<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);

class DB
{
    private $host = "localhost";
    private $user = "candra";
    private $pass = "11032712";
    private $database = "db_akademik";
    private $conn;

    public function __construct()
    {
        $this->conn = $this->koneksiDB();
    }

    public function koneksiDB()
    {
        $koneksi = mysqli_connect($this->host, $this->user, $this->pass, $this->database);
        return $koneksi;
    }

    // menampilkan seluruh data
    public function getData($sql)
    {
        $result = mysqli_query($this->conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        if (!empty($data)) {
            return $data;
        }
    }

    // menampilkan satu data
    public function getValue($sql){
        $result=mysqli_query($this->conn,$sql);
        return $row=mysqli_fetch_assoc($result);
    }

    // sun query sql
    public function runQuery($sql){
        $result=mysqli_query($this->conn,$sql);
    }
}