DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  email TEXT UNIQUE NOT NULL,
  password TEXT NOT NULL
);

CREATE TABLE buku (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  judul TEXT NOT NULL,
  penulis TEXT NOT NULL,
  kategori TEXT NOT NULL,
  isi TEXT NOT NULL,
  user_id INTEGER NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (nama, email, password) VALUES
('Vera Amalia', 'vera@mail.com', '123'),
('Singgih Adi', 'singgih@mail.com', '456'),
('Lusiana', 'lusi@mail.com', '789'),
('Krisologus', 'krisologus@mail.com', '098'),
('Novriadi', 'novriadi@mail.com', '765');

INSERT INTO buku (judul, penulis, kategori, isi, user_id) VALUES
('Statistika Deskriptif', 'Dr. Hana Prasetyo', 'Matematika', 'Buku ini membahas dasar statistika deskriptif...', 1),
('Etika Profesi', 'F. Nugroho', 'Filsafat', 'Pembahasan etika dalam dunia kerja dan akademik...', 2),
('Sistem Basis Data', 'L. Siregar', 'Komputer', 'Membahas ERD, SQL, dan normalisasi...', 1),
('Pengantar Sosiologi', 'Y. Rahmat', 'Sosiologi', 'Buku pengantar studi masyarakat dan perilaku sosial...', 2),
('Pemrograman Web', 'D. Aulia', 'Informatika', 'Dasar HTML, CSS, JavaScript, dan pengembangan web dinamis...', 1),
('Psikologi Pendidikan', 'R. Wahyuni', 'Psikologi', 'Menjelaskan teori dan aplikasi psikologi dalam pendidikan...', 2);