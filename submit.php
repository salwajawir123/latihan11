<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root"; // ganti kalau kamu pakai user lain
$pass = "";     // ganti kalau kamu pakai password
$db   = "umkm_smart";

// Buat koneksi
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Tangkap data dari form
$nama  = $_POST['nama'];
$email = $_POST['email'];
$pesan = $_POST['pesan'];

// Simpan ke database
$sql = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

if ($koneksi->query($sql) === TRUE) {
    echo "Pesan berhasil dikirim. <a href='index.php'>Kembali</a>";
} else {
    echo "Terjadi kesalahan: " . $koneksi->error;
}

$koneksi->close();
?>