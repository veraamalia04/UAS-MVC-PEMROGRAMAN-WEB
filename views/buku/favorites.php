<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Buku Favorit Saya</title>
  <link rel="stylesheet" href="views/style.css">
  <style>
    .grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }
    .card {
      border: 2px solid #ddd;
      padding: 16px;
      border-radius: 16px;
      width: 200px;
      text-align: center;
      background-color: #fdfdfd;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .card img {
      width: 100%;
      height: auto;
      border-radius: 8px;
    }
    .card h3 {
      margin: 10px 0;
      font-size: 1.1em;
    }
    .card a {
      display: inline-block;
      margin: 4px 6px;
      padding: 6px 10px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    .fav-btn {
      background-color: #ffeb3b;
      color: #000;
    }
    .fav-btn:hover {
      background-color: #fdd835;
    }
    .back-link {
      display: inline-block;
      margin: 20px 0;
      color: #007BFF;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php include 'views/header.php'; ?>

    <h1>⭐ Buku Favorit Saya</h1>

    <?php if (empty($buku)): ?>
      <p>Belum ada buku favorit. Yuk tambahkan dari 
        <a href="index.php?controller=buku&action=index">daftar buku 📚</a>.</p>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($buku as $b): ?>
          <div class="card">
            <img src="https://via.placeholder.com/200x260?text=📘" alt="Cover">
            <h3><?= htmlspecialchars($b['judul']) ?> 📖</h3>
            <a href="index.php?controller=buku&action=show&id=<?= $b['id'] ?>">Lihat Detail</a>
            <a href="index.php?controller=buku&action=toggleFavorite&id=<?= $b['id'] ?>" class="fav-btn">💔 Hapus dari Favorit</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <a class="back-link" href="index.php?controller=buku&action=index">⬅ Kembali ke Daftar Buku</a>
  </div>
</body>
</html>