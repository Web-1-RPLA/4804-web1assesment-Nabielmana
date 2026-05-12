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

$id = $_GET['id'];
$nama = $_POST['nama'];
$ktp = $_POST['ktp'];
$hp = $_POST['hp'];
$alamat = $_POST['alamat'];

$sql = "UPDATE tamu SET nama = '$nama', no_ktp = '$ktp', no_hp = '$hp', alamat = '$alamat' WHERE id = '$id'";
if (mysqli_query($conn, $sql)) {
  header("refresh:1;url=tamu.php");
  echo "Tamu berhasil disimpan";
} else {
  echo "Gagal disimpan";
}
?>