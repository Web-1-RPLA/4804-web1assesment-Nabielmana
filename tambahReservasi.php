<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Reservasi | 4904 607062500030 Nabiel Ilmana Al-Ghifary</title>
</head>
<body>
  <h1>Tambah Reservasi Baru</h1>
  <form action="proses_tambahReservasi.php" method="POST">
    <label for="id_tamu">Tamu </label>
    <br>
    <select id="tamu" name="id_tamu">
      <option value="">Pilih Kamar</option>
      <?php
      require_once "koneksi.php";
      $sql = "SELECT * FROM tamu";
      $result = mysqli_query($conn, $sql);
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<option value='" . $row['id'] . "'>" . $row['nama'] . "</option>";
        }
      } else {
        echo "<option value=''>Tidak ada Tamu </option>";
      }
      ?>
    </select>
    <br>
    <label for="kamar">Kamar </label>
    <br>
    <select name="id_kamar">
      <option value="">Pilih Kamar</option>
      <?php
      require_once "koneksi.php";
      $sql = "SELECT * FROM kamar";
      $result = mysqli_query($conn, $sql);
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<option value='" . $row['id'] . "'>" . $row['nomor_kamar'] . "</option>";
        }
      } else {
        echo "<option value=''>Tidak ada Kamar</option>";
      }
      ?>
    </select>
    <br>
    <label for="checkin">Check-in </label>
    <br>
    <input type="date" name="checkin">
    <br>
    <label for="checkout">Check-out </label>
    <br>
    <input type="date" name="checkout">
    <br>
    <br>
    <input type="submit" value="Simpan Reservasi">
    <a href="reservasi.php">Batal</a>
  </form>
</body>
</html>