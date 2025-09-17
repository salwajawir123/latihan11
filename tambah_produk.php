<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
// Ambil data dari form
$nama_produk = $_POST['nama_produk'];
$deskripsi = $_POST['deskripsi'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

// Cek apakah ada file gambar diupload
$nama_gambar = "";
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    $nama_gambar = basename($_FILES['gambar']['name']);
    $target = "uploads/" . $nama_gambar;
    move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
}

// Simpan ke database
$sql = "INSERT INTO produk (nama_produk, deskripsi, harga, stok, gambar)
        VALUES ('$nama_produk', '$deskripsi', $harga, $stok, '$nama_gambar')";

if ($koneksi->query($sql) === TRUE) {
    echo "✅ Produk berhasil ditambahkan. <br>
          <a href='form_tambah_produk.php'>Tambah Lagi</a> | 
          <a href='/TugasBesar_Webpro/index.php'>Beranda</a>";
} else {
    echo "❌ Terjadi kesalahan: " . $koneksi->error;
}

$koneksi->close();
?>
