<?php
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$sql = "
  SELECT 
    p.id, 
    pr.nama_produk, 
    pr.harga, 
    p.jumlah, 
    p.total_harga, 
    p.tanggal 
  FROM penjualan p
  JOIN produk pr ON p.id_produk = pr.id
  ORDER BY p.tanggal DESC
";

$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Penjualan - UMKM Smart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 1em;
      background-color: #f9f9f9;
    }

    h1 {
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 0.8em;
      text-align: left;
    }

    th {
      background-color: #3498db;
      color: white;
    }
  </style>
</head>
<body>

  <h1>Data Penjualan</h1>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Harga Satuan</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . $row['id'] . "</td>";
              echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
              echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
              echo "<td>" . $row['jumlah'] . "</td>";
              echo "<td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>";
              echo "<td>" . $row['tanggal'] . "</td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='6'>Belum ada data penjualan.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</body>
</html>
