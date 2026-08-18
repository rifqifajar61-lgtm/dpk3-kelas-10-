<?php
class database{

    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "smk6";
    var $koneksi = "";

    function __construct(){
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password,$this->database);
    }

    function tampil_data()
    {
        $data = mysqli_query($this->koneksi,"select * from siswa");
        while($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    function tambah_data($nama, $kelas, $hobi)
    {
       mysqli_query($this->koneksi,"insert into siswa values(NULL,'$nama', '$kelas', '$hobi')");
    }

    function edit($nis)
    {
        $data = mysqli_query($this->koneksi, "select * from siswa where nis = '$nis'");
        while ($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    function update($nis, $nama, $kelas, $hobi)
    {
        mysqli_query($this->koneksi, "update siswa set nama='$nama', kelas='$kelas', hobi='$hobi' where nis='$nis' ");
    }

    function hapus($nis)
{
    mysqli_query($this->koneksi, "delete from siswa where nis = '$nis'");
}
}
?>