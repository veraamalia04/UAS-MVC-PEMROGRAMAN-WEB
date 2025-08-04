<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Buku</title>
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
      background-color: #2196F3;
      color: white;
      cursor: pointer;
    }
    .btn {
      background-color: #888;
      margin-left: 10px;
    }
    button:hover {
      background-color: #1e88e5;
    }
    .btn:hover {
      background-color: #777;
    }
  </style>
</head>
<body>
<div class="container">
  <h1>✏️ Edit Buku</h1>
  <form method="POST" action="index.php?controller=buku&action=update&id=<?= $buku['id'] ?>">
    <input type="hidden" name="id" value="<?= $buku['id'] ?>">

    <label>Judul:</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required><br>

    <label>Penulis:</label>
    <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required><br>

    <label>Kategori:</label>
    <input type="text" name="kategori" value="<?= htmlspecialchars($buku['kategori']) ?>" required><br>

    <label>Isi:</label>
    <textarea name="isi" required><?= htmlspecialchars($buku['isi']) ?></textarea><br>

    <button type="submit">Update</button>
    <a href="index.php?controller=buku&action=index"><button type="button">Batal</button></a>
</form>

</div>
</body>
</html>