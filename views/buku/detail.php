<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Buku</title>
  <style>
    body {
      font-family: sans-serif;
      background: #fefefe;
      padding: 20px;
    }
    .container {
      max-width: 700px;
      margin: auto;
      background: #fff6f2;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    h1 {
      color: #6b4c3b;
    }
    p {
      line-height: 1.6;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      background: #bfa48a;
      color: white;
      padding: 8px 14px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1><?= htmlspecialchars($buku['judul']) ?></h1>
    <p><strong>Penulis:</strong> <?= htmlspecialchars($buku['penulis']) ?></p>
    <p><strong>Kategori:</strong> <?= htmlspecialchars($buku['kategori']) ?></p>
    <p><strong>Isi:</strong></p>
    <p><?= nl2br(htmlspecialchars($buku['isi'])) ?></p>
    <a href="index.php?controller=buku&action=index" class="btn">⬅️ Kembali ke Daftar Buku</a>
  </div>
</body>
</html>