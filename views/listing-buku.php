<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Buku</title>
  <link rel="stylesheet" href="public/style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f2ef;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 980px;
      margin: 40px auto;
      background: #fff;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #543c2c;
      margin-bottom: 25px;
    }
    .btn {
      background: #b89e87;
      color: white;
      border: none;
      padding: 8px 14px;
      margin: 5px 5px 5px 0;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      font-size: 14px;
    }
    .btn.delete {
      background: #d66;
    }
    .search-box {
      margin: 15px 0 25px;
      display: flex;
      gap: 8px;
    }
    .search-box input[type="text"] {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .grid {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
    }
    .card {
      flex: 1 1 260px;
      background: #fff9f3;
      border-radius: 12px;
      padding: 18px;
      border: 1px solid #e0d6cc;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      position: relative;
    }
    .card h3 {
      margin-top: 0;
      font-size: 18px;
    }
    .card p {
      margin: 6px 0;
      color: #4d3b31;
    }
    .actions {
      margin-top: 12px;
    }
    .icon {
      font-size: 20px;
      margin-right: 4px;
    }
    .title-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }
    form.inline {
      display: inline;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="title-header">
      <h1>📚 Daftar Buku Referensi Kuliah</h1>
      <div>
        <a href="index.php?controller=buku&action=create" class="btn">➕ Tambah Buku</a>
        <?php if (isset($_GET['favorite'])): ?>
          <a href="index.php?controller=buku&action=index" class="btn">🔁 Lihat Semua</a>
        <?php else: ?>
          <a href="index.php?controller=buku&action=index&favorite=1" class="btn">💖 Lihat Favorit</a>
        <?php endif; ?>
      </div>
    </div>

    <form method="GET" class="search-box">
      <input type="hidden" name="controller" value="buku">
      <input type="hidden" name="action" value="index">
      <input type="text" name="q" placeholder="🔍 Cari judul, penulis, atau kategori" value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
      <button type="submit" class="btn">Cari</button>
    </form>

    <div class="grid">
      <?php foreach ($buku as $b): ?>
        <div class="card">
          <h3>📘 <?= htmlspecialchars($b['judul']) ?></h3>
          <p>✍️ <strong>Penulis:</strong> <?= htmlspecialchars($b['penulis']) ?></p>
          <p>📂 <strong>Kategori:</strong> <?= htmlspecialchars($b['kategori']) ?></p>

          <div class="actions">
            <a href="index.php?controller=buku&action=show&id=<?= $b['id'] ?>" class="btn">📖 Detail</a>
            <a href="index.php?controller=buku&action=toggleFavorite&id=<?= $b['id'] ?>" class="btn">
              <?= in_array($b['id'], $favorites ?? []) ? '💖 Favorit' : '🤍 Favoritkan' ?>
            </a>
            <a href="index.php?controller=buku&action=edit&id=<?= $b['id'] ?>" class="btn">✏️ Edit</a>
            <form action="index.php?controller=buku&action=delete&id=<?= $b['id'] ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
              <button type="submit" class="btn delete">🗑️ Hapus</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>