<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Produk</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 2em;
    }
    form {
      max-width: 500px;
      margin: auto;
      display: flex;
      flex-direction: column;
      gap: 1em;
    }
    input, textarea {
      padding: 0.5em;
      font-size: 1em;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background-color: #3498db;
      color: white;
      padding: 0.7em;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <h2>Form Tambah Produk</h2>

  <form action="tambah_produk.php" method="POST" enctype="multipart/form-data">
    <label>Nama Produk:</label>
    <input type="text" name="nama_produk" required>

    <label>Deskripsi:</label>
    <textarea name="deskripsi" rows="4"></textarea>

    <label>Harga:</label>
    <input type="number" name="harga" step="0.01" required>

    <label>Stok:</label>
    <input type="number" name="stok" required>

    <label>Gambar Produk (opsional):</label>
    <input type="file" name="gambar">

    <button type="submit">Tambah Produk</button>
  </form>

</body>
</html>
