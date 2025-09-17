<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>UMKM Smart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 90%;
      max-width: 1200px;
      margin: auto;
    }

    header {
      background-color: #2c3e50;
      color: white;
    }

    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1em 0;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 1em;
      padding: 0;
      margin: 0;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    html {
  scroll-behavior: smooth;
    }

    .hero {
  background-color: rgb(143, 105, 63); 
  background-size: cover;
  background-position: center;
  color: ;
  padding: 4em 0;
  text-align: center;
}


    .btn {
      background-color: white;
      color:rgb(132, 199, 244);
      padding: 0.5em 1em;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      display: inline-block;
      margin-top: 1em;
    }

    .fitur, .tentang, .kontak {
      padding: 2em 0;
    }

    .fitur-list {
      display: flex;
      gap: 2em;
      flex-wrap: wrap;
    }

    .fitur-item {
      flex: 1;
      min-width: 250px;
      background-color: #ecf0f1;
      padding: 1em;
      border-radius: 10px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1em;
    }

    input, textarea {
      padding: 0.5em;
      width: 100%;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      background-color: #3498db;
      color: white;
      border: none;
      padding: 0.7em;
      border-radius: 5px;
      cursor: pointer;
    }

    footer {
      background-color: #2c3e50;
      color: white;
      text-align: center;
      padding: 1em 0;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="container header-content">
      <h1>UMKM Smart</h1>
      <nav>
        <ul>
          <li><a href="#fitur">Fitur</a></li>
          <li><a href="#tentang">Tentang</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h2>Digitalisasi UMKM Anda</h2>
      <p>Kelola produk, penjualan, dan laporan keuangan dengan mudah dan efisien.</p>
      <a href="#fitur" class="btn">Pelajari Lebih Lanjut</a>
    </div>
  </section>

  <!-- Fitur -->
  <section id="fitur" class="fitur">
    <div class="container">
      <h3>Fitur Unggulan</h3>
      <div class="fitur-list">
        <div class="fitur-item">
         <a href="List_Produk.php">Manajemen Produk</a>
          <p>Tambah, edit, hapus dan kelola stok produk dengan mudah.</p>
        </div>
        <div class="fitur-item">
        <a href="Katalog.php">Penjualan Online</a>
          <p>Toko online yang siap pakai untuk menjangkau lebih banyak pelanggan.</p>
        </div>
        <div class="fitur-item">
       <a href="laporan_keuangan.php">Laporan Keuangan</a>
          <p>Pantau pemasukan dan pengeluaran secara real-time.</p>
        </div>
      </div>
    </div>
  </section>


  <!-- Tentang -->
  <section id="tentang" class="tentang">
    <div class="container">
      <h3>Tentang UMKM Smart</h3>
      <p>UMKM Smart adalah platform digital yang dirancang untuk membantu pelaku UMKM dalam mengelola usaha mereka secara efisien dan modern.</p>
    </div>
  </section>

<!-- Kontak -->
<section id="kontak" class="kontak">
  <div class="container">
    <h3>Hubungi Kami</h3>
    <form method="POST" action="submit.php">
      <input type="text" name="nama" placeholder="Nama" required>
      <input type="email" name="email" placeholder="Email" required>
      <textarea name="pesan" placeholder="Pesan Anda" required></textarea>
      <button type="submit">Kirim</button>
    </form>
  </div>
</section>




  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; 2025 UMKM Smart. Semua Hak Dilindungi.</p>
    </div>
  </footer>
</body>
</html>
