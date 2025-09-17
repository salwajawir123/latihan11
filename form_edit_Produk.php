<?php
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil id produk dari query string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query produk berdasarkan id
$sql = "SELECT * FROM produk WHERE id = $id";
$result = $koneksi->query($sql);

if ($result->num_rows == 0) {
    echo "Produk tidak ditemukan.";
    exit;
}

$produk = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Edit Produk - UMKM Smart</title>
</head>
<body>
  <h1>Edit Produk</h1>
  <form method="POST" action="proses_edit_produk.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $produk['id']; ?>">

    <label>Nama Produk:</label><br>
    <input type="text" name="nama_produk" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi" required><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" value="<?php echo $produk['harga']; ?>" required><br>

    <label>Stok:</label><br>
    <input type="number" name="stok" value="<?php echo $produk['stok']; ?>" required><br>

    <label>Gambar Produk (kosongkan jika tidak ingin mengubah):</label><br>
    <input type="file" name="gambar"><br>
    <?php if ($produk['gambar']) : ?>
      <img src="uploads/<?php echo htmlspecialchars($produk['gambar']); ?>" alt="gambar produk" style="max-width: 150px;"><br>
    <?php endif; ?>

    <button type="submit">Simpan Perubahan</button>
  </form>
  <br>
  <a href="list_produk.php">Kembali ke Daftar Produk</a>
</body>
</html>
