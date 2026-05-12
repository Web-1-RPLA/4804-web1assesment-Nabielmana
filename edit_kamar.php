<?php
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "SELECT * FROM kamar WHERE id = $id";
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
  <h1>Edit Kamar</h1>
  <?php while ($row = mysqli_fetch_array($result)) { ?>
  <form action="proses_tambahKamar.php?id=<?php echo $row['id'] ?>" method="POST">
    <label for="nomor">Nomor Kamar </label>
    <br>
    <input type="text" name="nomor" value="<?php echo $row['nomor_kamar'] ?>">
    <br>
    <label for="tipe">Tipe Kamar </label>
    <br>
    <select name="tipe">
      <option value="Single" <?php if ($row['tipe_kamar'] == "Single") {"selected";} ?>>Single</option>
      <option value="Double" <?php if ($row['tipe_kamar'] == "Double") {"selected";} ?>>Double</option>
      <option value="Suite" <?php if ($row['tipe_kamar'] == "Suitex") {"selected";} ?>>Suite</option>
    </select>
    <br>
    <label for="harga">Harga/Malam </label>
    <br>
    <input type="text" name="harga" value="<?php echo $row['harga_per_malam'] ?>"> 
    <br>
    <br>
    <input type="submit" value="Simpan Kamar">
    <a href="kamar.php">Batal</a>
    <?php 
  }
}
?>
  </form>
</body>
</html>