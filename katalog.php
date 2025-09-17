<?php
// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil semua produk
$sql = "SELECT * FROM produk";
$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Katalog Produk - UMKM Smart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 1em;
      background-color: #f9f9f9;
    }
    h1 {
      text-align: center;
    }
    .katalog {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-top: 20px;
    }
    .produk {
      width: 250px;
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .produk:hover {
      transform: translateY(-5px);
    }
    .produk img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .produk-info {
      padding: 15px;
    }
    .produk-info h3 {
      margin: 0 0 10px;
      font-size: 1.1em;
    }
    .produk-info p {
      margin: 5px 0;
    }
    .harga {
      color: #e67e22;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <h1>Katalog Produk UMKM Smart</h1>
  <div class="katalog">
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='produk'>";
            if ($row['gambar']) {
                echo "<img src='uploads/" . htmlspecialchars($row['gambar']) . "' alt='gambar produk'>";
            } else {
                echo "<img src='uploads/default.jpg' alt='default'>";
            }
echo "<div class='produk-info'>";
echo "<h3>" . htmlspecialchars($row['nama_produk']) . "</h3>";
echo "<p class='harga'>Rp " . number_format($row['harga'], 0, ',', '.') . "</p>";
echo "<p>Stok: " . $row['stok'] . "</p>";
echo "<p>" . htmlspecialchars($row['deskripsi']) . "</p>";

// ⬇ Tambahkan Form Beli
echo "<form action='beli.php' method='POST'>";
echo "<input type='hidden' name='id' value='" . $row['id'] . "'>";
echo "<input type='number' name='jumlah' value='1' min='1' max='" . $row['stok'] . "' required>";
echo "<button type='submit'>Beli</button>";
echo "</form>";

echo "</div></div>";

        }
    } else {
        echo "<p>Tidak ada produk tersedia.</p>";
    }
    ?>
  </div>

</body>
</html>
