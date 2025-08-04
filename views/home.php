<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda</title>
  <link rel="stylesheet" href="./views/style.css">

</head>
<body>
  <div class="container">
    <h1>Selamat Datang di Katalog Buku Referensi Kuliah</h1>
    <p>Jelajahi berbagai referensi untuk mendukung studi kamu.</p>
    <a href="?page=buku" class="btn">Lihat Daftar Buku</a>
  </div>
</body>
</html>

<style>
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f5f2eb;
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
}

a {
  color: #7a6e52;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

.btn {
  display: inline-block;
  padding: 10px 20px;
  background-color: #a3907c;
  color: white;
  border-radius: 5px;
  margin-top: 15px;
  transition: background-color 0.3s;
}

.btn:hover {
  background-color: #8a7763;
}
</style>