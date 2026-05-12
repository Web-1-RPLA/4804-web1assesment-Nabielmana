<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservasi | 4904 607062500030 Nabiel Ilmana Al-Ghifary</title>
  <script>
    function confirmDel() {
      return confirm("Hapus Data Ini?")
    }
  </script>
  <style>
    table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .empty-message {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }
  </style>
</head>
<body>
  
  <h1>Daftar Reservasi</h1>
  <a href="index.php">Home   |  </a>
  <a href="tambahReservasi.php">Tambah Reservasi</a>
  <hr>
  <br>
  <?php
  require_once "koneksi.php";

  $sql = "SELECT m.id, m.nama AS 'nama_tamu', k.tipe_kamar as 'tipe_kamar', k.nomor_kamar AS 'nomor', r.status, r.tanggal_checkin, r.tanggal_checkout FROM tamu m INNER JOIN kamar k ON m.id = k.id INNER JOIN reservasi r";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
  ?>

  <table border="1">
    <tr>
      <th>ID</th>
      <th>Tamu</th>
      <th>Kamar</th>
      <th>Tipe</th>
      <th>Check-in</th>
      <th>Check-out</th>
      <th>Status</th>
    </tr>
    <?php  
    $nomor = 0;
    while ($row = mysqli_fetch_assoc($result)) {
      $nomor++;
    ?>
    <tr>
      <td><?php echo $nomor ?></td>
      <td><?php echo $row['nama_tamu']; ?></td>
      <td><?php echo $row['nomor']; ?></td>
      <td><?php echo $row['tipe_kamar']; ?></td>
      <td><?php echo $row['tanggal_checkin']; ?></td>
      <td><?php echo $row['tanggal_checkout']; ?></td>
      <td><?php echo $row['status']; ?></td>
    </tr>
    <?php  
    }
  } else {
    echo '<div class="empty-message">Belum ada data Reservasi</div>';
  }
    ?>
  </table>
</body>
</html>