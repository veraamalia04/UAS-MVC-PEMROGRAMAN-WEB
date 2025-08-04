<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku</title>
    <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #fdfaf3;
      color: #2e2b27;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 800px;
      margin: 50px auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: #5c4b3b;
      margin-bottom: 20px;
      text-align: center;
    }

    .card {
      background: #f0ece3;
      padding: 20px;
      margin-bottom: 15px;
      border-left: 5px solid #a3907c;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .card p {
      margin: 10px 0;
      line-height: 1.5;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #a3907c;
      color: white;
      border-radius: 5px;
      margin-top: 15px;
      text-decoration: none;
      transition: background-color 0.3s;
      margin-right: 10px;
    }

    .btn:hover {
      background-color: #8a7763;
    }

    .actions {
      margin-top: 20px;
      text-align: center;
    }
    </style>
</head>
<body>
    <div class="container">
        <h1>📘 <?= htmlspecialchars($buku['judul']) ?></h1>

        <div class="card">
            <p><strong>✍️ Penulis:</strong> <?= htmlspecialchars($buku['penulis']) ?></p>
            <p><strong>📅 Tahun:</strong> <?= htmlspecialchars($buku['tahun']) ?></p>
            <p><strong>🎓 Mata Kuliah:</strong> <?= htmlspecialchars($buku['mata_kuliah']) ?></p>
            <p><strong>📁 Kategori:</strong> <?= htmlspecialchars($buku['kategori']) ?></p>
            <p><strong>📝 Deskripsi:</strong><br><?= nl2br(htmlspecialchars($buku['deskripsi'])) ?></p>
        </div>

        <h3>📖 Isi Buku:</h3>
        <div class="card">
            <p><?= nl2br(htmlspecialchars($buku['isi'])) ?></p>
        </div>

        <div class="actions">
            <a class="btn" href="index.php?controller=buku&action=index">&larr; Kembali ke daftar</a>
            <a class="btn" href="index.php?controller=buku&action=favoritkan&id=<?= $buku['id'] ?>">⭐ Favoritkan Buku</a>
        </div>
    </div>
</body>
</html>