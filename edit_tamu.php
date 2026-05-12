<?php
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "SELECT * FROM tamu WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Tamu | 4904 607062500030 Nabiel Ilmana Al-Ghifary</title>
</head>
<body>
  <h1>Edit Tamu</h1>
  <?php while ($row = mysqli_fetch_array($result)) { ?>
  <form action="proses_editTamu.php?id=<?php echo $row['id'] ?>" method="POST">
    <label for="nama">Nama Lengkap </label>
    <br>
    <input type="text" name="nama" value="<?php echo $row['nama'] ?>">
    <br>
    <label for="ktp">Nomor KTP </label>
    <br>
    <input type="text" name="ktp" value="<?php echo $row['no_ktp'] ?>">
    <br>
    <label for="hp">Nomor HP </label>
    <br>
    <input type="text" name="hp" value="<?php echo $row['no_hp'] ?>">
    <br>
    <label for="alamat">Alamat </label>
    <br>
    <input type="text" name="alamat" value="<?php echo $row['alamat'] ?>">
    <br>
    <br>
    <input type="submit" value="Ubah Tamu">
    <a href="tamu.php">Batal</a>
    <?php 
  }
}
?>
  </form>
</body>
</html>