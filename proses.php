<?php
include 'koneksi.php';


if (isset($_POST['tambah'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama_siswa'];
    $jenis = $_POST['jenis_pelanggaran'];
    $poin = $_POST['poin'];

    $query = "INSERT INTO pelanggaran (nis, nama_siswa, jenis_pelanggaran, poin) VALUES ('$nis', '$nama', '$jenis', '$poin')";
    mysqli_query($conn, $query);
    header("Location: index.php");
}


if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pelanggaran WHERE id='$id'");
    header("Location: index.php");
}
?>