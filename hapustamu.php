<?php 
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "DELETE FROM tamu WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if ($result) {
  header("refresh:1;url=tamu.php");
  echo "Tamu berhasil dihapus";
}
?>