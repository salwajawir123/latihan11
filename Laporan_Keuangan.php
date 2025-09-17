<?php
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Inisialisasi array transaksi
$transaksi = [];

// Ambil data dari penjualan (otomatis dianggap pemasukan)
$sql_penjualan = "SELECT p.id AS id, pr.nama_produk AS deskripsi, p.total_harga AS jumlah, 'pemasukan' AS jenis, p.tanggal AS tanggal 
                  FROM penjualan p 
                  JOIN produk pr ON p.id_produk = pr.id";
$result_penjualan = $koneksi->query($sql_penjualan);

if ($result_penjualan && $result_penjualan->num_rows > 0) {
    while ($row = $result_penjualan->fetch_assoc()) {
        $transaksi[] = $row;
    }
}

// Urutkan transaksi berdasarkan tanggal terbaru
if (!empty($transaksi)) {
    usort($transaksi, function($a, $b) {
        return strtotime($b['tanggal']) - strtotime($a['tanggal']);
    });
}

// Hitung total pemasukan & pengeluaran
$totalPemasukan = 0;
$totalPengeluaran = 0;

foreach ($transaksi as $t) {
    if ($t['jenis'] == 'pemasukan') {
        $totalPemasukan += $t['jumlah'];
    } else {
        $totalPengeluaran += $t['jumlah'];
    }
}

$saldo = $totalPemasukan - $totalPengeluaran;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Laporan Keuangan - UMKM Smart</title>
  <style>
    body { font-family: Arial; background: #f4f6f8; padding: 20px; }
    .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    .summary { background: #ecf0f1; padding: 10px; border-radius: 8px; }
    .pemasukan { color: green; }
    .pengeluaran { color: red; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Laporan Keuangan</h1>
    <div class="summary">
      <p><strong>Total Pemasukan:</strong> Rp <?= number_format($totalPemasukan, 0, ',', '.') ?></p>
      <p><strong>Total Pengeluaran:</strong> Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?></p>
      <p><strong>Saldo Saat Ini:</strong> Rp <?= number_format($saldo, 0, ',', '.') ?></p>
    </div>

    <h3>Riwayat Transaksi</h3>
    <table>
      <thead>
        <tr>
          <th>Deskripsi</th>
          <th>Jumlah</th>
          <th>Jenis</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transaksi as $t): ?>
          <tr>
            <td><?= htmlspecialchars($t['deskripsi']) ?></td>
            <td class="<?= $t['jenis'] ?>">Rp <?= number_format($t['jumlah'], 0, ',', '.') ?></td>
            <td class="<?= $t['jenis'] ?>"><?= ucfirst($t['jenis']) ?></td>
            <td><?= date("d-m-Y H:i", strtotime($t['tanggal'])) ?></td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</body>
</html>
