<?php
require_once "koneksi.php";

if(empty($_POST['nama'])) {
  echo 'Nama harus diisi';
  exit();
}
if(empty($_POST['ktp'])) {
  echo 'No KTP harus diisi';
  exit();
}
if(empty($_POST['hp'])) {
  echo 'No HP harus diisi';
  exit();
}
if(empty($_POST['alamat'])) {
  echo 'Alamat harus diisi';
  exit();
}

$nama = $_POST['nama'];
$ktp = $_POST['ktp'];
$hp = $_POST['hp'];
$alamat = $_POST['alamat'];

$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) VALUES ('$nama', '$ktp', '$hp', '$alamat')";
if (mysqli_query($conn, $sql)) {
  header("refresh:1;url=tamu.php");
  echo "Tamu berhasil disimpan";
} else {
  echo "Gagal disimpan";
}
?>