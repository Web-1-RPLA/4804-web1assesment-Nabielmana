<?php
require_once "koneksi.php";

if(empty($_POST['id_tamu'])) {
  echo 'Tamu harus diisi';
  exit();
}
if(empty($_POST['id_kamar'])) {
  echo 'Kamar harus diisi';
  exit();
}
if(empty($_POST['checkin'])) {
  echo 'Tanggal Checkin harus diisi';
  exit();
}
if(empty($_POST['checkout'])) {
  echo 'Tanggal Checkout harus diisi';
  exit();
}

$tamu = $_POST['id_tamu'];
$kamar = $_POST['id_kamar'];
$checkin = $_POST['checkin'];
$checkout = $_POST['checkout'];

$sql = "INSERT INTO reservasi (id_tamu, id_kamar, tanggal_checkin, tanggal_checkout) VALUES ('$_POST[id_tamu]', '$_POST[id_kamar]', '$_POST[checkin]', '$_POST[checkout]')";
if (mysqli_query($conn, $sql)) {
  header("refresh:1;url=reservasi.php");
  echo "Reservasi berhasil disimpan";
} else {
  echo "Gagal disimpan";
}
?>