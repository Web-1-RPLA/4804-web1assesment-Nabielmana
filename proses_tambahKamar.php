<?php
require_once "koneksi.php";

if(empty($_POST['nomor'])) {
  echo 'Nama harus diisi';
  exit();
}
if(empty($_POST['harga'])) {
  echo 'No KTP harus diisi';
  exit();
}

$nomor = $_POST['nomor'];
$harga = $_POST['harga'];
$tipe = $_POST['tipe'];

$sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam) VALUES ('$nomor', '$tipe' , '$harga')";
if (mysqli_query($conn, $sql)) {
  header("refresh:1;url=kamar.php");
  echo "Kamar berhasil disimpan";
} else {
  echo "Gagal disimpan";
}
?>