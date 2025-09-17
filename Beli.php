<?php
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_produk = $_POST["id_produk"];
    $qty = $_POST["qty"];

    // Ambil harga produk
    $produk = $koneksi->query("SELECT harga FROM produk WHERE id = $id_produk")->fetch_assoc();
    $harga = $produk["harga"];
    $total_harga = $harga * $qty;

    // Masukkan ke tabel penjualan
    $stmt = $koneksi->prepare("INSERT INTO penjualan (id_produk, qty, total_harga, tanggal) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iid", $id_produk, $qty, $total_harga);
    $stmt->execute();

    echo "Pembelian berhasil!";
}
?>
