<?php
// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil keyword dari form pencarian
$keyword = isset($_GET['keyword']) ? $koneksi->real_escape_string($_GET['keyword']) : '';

// Query ambil data produk dengan filter pencarian jika ada keyword
if ($keyword) {
    $sql = "SELECT * FROM produk WHERE nama_produk LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%'";
} else {
    $sql = "SELECT * FROM produk";
}

$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Daftar Produk - UMKM Smart</title>
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1em;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 0.8em;
      text-align: left;
    }
    th {
      background-color: #3498db;
      color: white;
    }
    img {
      max-width: 100px;
      height: auto;
    }
    form {
      margin-bottom: 1em;
    }
    input[type="text"] {
      padding: 0.5em;
      width: 250px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      padding: 0.5em 1em;
      border-radius: 5px;
      border: none;
      background-color: #3498db;
      color: white;
      cursor: pointer;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h1>Daftar Produk</h1>

  <form method="GET" action="list_produk.php">
    <input type="text" name="keyword" placeholder="Cari produk..." value="<?php echo htmlspecialchars($keyword); ?>">
    <button type="submit">Cari</button>
  </form>

  <a href="form_tambah_produk.php">Tambah Produk</a> | <a href="index.html">Beranda</a>
  
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Gambar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . $row['id'] . "</td>";
              echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
              echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
              echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
              echo "<td>" . $row['stok'] . "</td>";
              echo "<td>";
              if ($row['gambar']) {
                  echo "<img src='uploads/" . htmlspecialchars($row['gambar']) . "' alt='gambar produk'>";
              } else {
                  echo "Tidak ada gambar";
              }
              echo "</td>";
              echo "<td><a href='form_edit_produk.php?id=" . $row['id'] . "'>Edit</a> | <a href='delete_produk.php?id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus produk ini?\");'>Hapus</a></td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='7'>Produk tidak ditemukan.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</body>
</html>
