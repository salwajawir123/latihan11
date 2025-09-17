<?php
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$id = intval($_POST['id']);
$nama_produk = $_POST['nama_produk'];
$deskripsi = $_POST['deskripsi'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

// Cek upload gambar baru
$nama_gambar = "";
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    $nama_gambar = basename($_FILES['gambar']['name']);
    $target = "uploads/" . $nama_gambar;
    move_uploaded_file($_FILES['gambar']['tmp_name'], $target);

    // Update dengan gambar baru
    $sql = "UPDATE produk SET 
            nama_produk = '$nama_produk', 
            deskripsi = '$deskripsi', 
            harga = $harga, 
            stok = $stok, 
            gambar = '$nama_gambar' 
            WHERE id = $id";
} else {
    // Update tanpa mengubah gambar
    $sql = "UPDATE produk SET 
            nama_produk = '$nama_produk', 
            deskripsi = '$deskripsi', 
            harga = $harga, 
            stok = $stok 
            WHERE id = $id";
}

if ($koneksi->query($sql) === TRUE) {
    echo "✅ Produk berhasil diperbarui. <br><a href='list_produk.php'>Kembali ke Daftar Produk</a>";
} else {
    echo "❌ Terjadi kesalahan: " . $koneksi->error;
}

$koneksi->close();
?>
