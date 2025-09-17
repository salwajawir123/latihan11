<?php
$koneksi = new mysqli("localhost", "root", "", "umkm_smart");

$sql = "
  SELECT 
    DATE(tanggal) AS tanggal,
    SUM(total_harga) AS total_pendapatan
  FROM penjualan
  GROUP BY DATE(tanggal)
  ORDER BY tanggal
";

$result = $koneksi->query($sql);

$tanggal = [];
$pendapatan = [];

while ($row = $result->fetch_assoc()) {
    $tanggal[] = $row['tanggal'];
    $pendapatan[] = $row['total_pendapatan'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Keuangan</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: Arial, sans-serif; padding: 2em; background: #f9f9f9; }
    h2 { text-align: center; }
    .chart-container { width: 80%; margin: auto; }
  </style>
</head>
<body>

<h2>Laporan Keuangan</h2>

<!-- Tambahkan bagian laporan detail lain di sini, misalnya tabel pengeluaran -->

<div class="chart-container">
  <canvas id="grafikPendapatan"></canvas>
</div>

<script>
  const ctx = document.getElementById('grafikPendapatan').getContext('2d');
  const grafik = new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?php echo json_encode($tanggal); ?>,
      datasets: [{
        label: 'Pendapatan Harian (Rp)',
        data: <?php echo json_encode($pendapatan); ?>,
        borderColor: 'rgba(46, 204, 113, 1)',
        backgroundColor: 'rgba(46, 204, 113, 0.2)',
        borderWidth: 2,
        fill: true,
        tension: 0.3
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>

</body>
</html>
