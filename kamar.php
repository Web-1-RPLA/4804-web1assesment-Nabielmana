<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kamar | 4904 607062500030 Nabiel Ilmana Al-Ghifary</title>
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
  
  <h1>Data Kamar</h1>
  <a href="index.php">Home   |  </a>
  <a href="tambahKamar.php">Tambah Kamar</a>
  <hr>
  <br>
  <?php
  require_once "koneksi.php";

  $sql = "SELECT * FROM kamar";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
  ?>

  <table border="1">
    <tr>
      <th>ID</th>
      <th>Kamar</th>
      <th>Tipe</th>
      <th>Harga/Malam</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
    <?php  
    $nomor = 0;
    while ($row = mysqli_fetch_assoc($result)) {
      $nomor++;
    ?>
    <tr>
      <td><?php echo $nomor ?></td>
      <td><?php echo $row['nomor_kamar']; ?></td>
      <td><?php echo $row['tipe_kamar']; ?></td>
      <td>Rp <?php echo $row['harga_per_malam']; ?></td>
      <td><?php echo $row['status']; ?></td>
      <td><a href="edit_kamar.php?id=<?php echo $row['id'] ?>">Edit  </a><a href="hapuskamar.php?id=<?php echo $row['id'] ?>" onclick="confirmDel()">  Hapus</a></td>
    </tr>
    <?php  
    }
  } else {
    echo '<div class="empty-message">Belum ada data Kamar</div>';
  }
    ?>
  </table>
</body>
</html>