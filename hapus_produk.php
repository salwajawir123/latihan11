<?php
// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Optional: Hapus file gambar dari folder uploads jika ada
    $cekGambar = $koneksi->query("SELECT gambar FROM produk WHERE id = $id");
    if ($cekGambar && $cekGambar->num_rows > 0) {
        $data = $cekGambar->fetch_assoc();
        if ($data['gambar'] && file_exists("uploads/" . $data['gambar'])) {
            unlink("uploads/" . $data['gambar']);
        }
    }

    // Hapus data produk dari database
    $sql = "DELETE FROM produk WHERE id = $id";
    if ($koneksi->query($sql) === TRUE) {
        header("Location: list_produk.php");
        exit;
    } else {
        echo "Error menghapus produk: " . $koneksi->error;
    }
} else {
    echo "ID produk tidak valid.";
}
$koneksi->close();
?>
