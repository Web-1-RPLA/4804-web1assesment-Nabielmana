<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Kamar | 4904 607062500030 Nabiel Ilmana Al-Ghifary</title>
</head>
<body>
  <h1>Tambah Kamar Baru</h1>
  <form action="proses_tambahKamar.php" method="POST">
    <label for="nomor">Nomor Kamar </label>
    <br>
    <input type="text" name="nomor" id="">
    <br>
    <label for="tipe">Tipe Kamar </label>
    <br>
    <select name="tipe">
      <option value="Single">Single</option>
      <option value="Double">Double</option>
      <option value="Suite">Suite</option>
    </select>
    <br>
    <label for="harga">Harga/Malam </label>
    <br>
    <input type="text" name="harga"> 
    <br>
    <br>
    <input type="submit" value="Simpan Kamar">
    <a href="kamar.php">Batal</a>
  </form>
</body>
</html>