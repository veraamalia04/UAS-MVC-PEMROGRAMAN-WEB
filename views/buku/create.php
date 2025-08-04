<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Buku</title>
  <link rel="stylesheet" href="views/style.css">
  <style>
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
      margin-bottom: 20px;
      font-size: 24px;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input[type="text"], textarea {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 5px;
      font-size: 16px;
    }
    button, .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      border: none;
      font-size: 16px;
      background-color: #4CAF50;
      color: white;
      cursor: pointer;
    }
    .btn {
      background-color: #888;
      margin-left: 10px;
    }
    button:hover {
      background-color: #45a049;
    }
    .btn:hover {
      background-color: #777;
    }
  </style>
</head>
<body>
<div class="container">
  <h1>📚 Tambah Buku Baru</h1>
  <form action="index.php?controller=buku&action=store" method="post">
    <label>Judul:</label>
    <input type="text" name="judul" required><br>

    <label>Penulis:</label>
    <input type="text" name="penulis" required><br>

    <label>Kategori:</label>
    <input type="text" name="kategori" required><br>

    <label>Isi:</label>
    <textarea name="isi" required></textarea><br>

    <button type="submit">Simpan</button>
    <a href="index.php?controller=buku&action=index"><button type="button">Batal</button></a>
</form>

  </form>
</div>
</body>
</html>