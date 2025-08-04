# 📚 Aplikasi Manajemen Buku Digital – Proyek UAS Pemrograman Web

Aplikasi ini merupakan sistem manajemen buku berbasis web sederhana yang dibangun dengan pola Model-View-Controller (MVC) menggunakan bahasa pemrograman PHP dan database SQLite3. Tujuan dibuatnya aplikasi ini adalah sebagai implementasi dari materi yang telah dipelajari selama perkuliahan, khususnya pada mata kuliah Pemrograman Web, sekaligus menjadi proyek Ujian Akhir Semester (UAS). Aplikasi ini memungkinkan pengguna untuk melihat daftar buku, mencari buku berdasarkan kata kunci tertentu, menandai buku favorit, serta melakukan pengelolaan data buku seperti menambah, mengedit, dan menghapus entri buku.

Setelah itu, buka browser dan akses `http://localhost:8000/index.php` untuk menggunakan aplikasi. Semua file dan folder telah disiapkan, termasuk file database (`data/database.db`) sehingga pengguna tidak perlu melakukan inisialisasi atau migrasi data secara manual.

Saat pertama kali dibuka, halaman utama akan menampilkan daftar buku dalam bentuk grid yang menarik. Setiap buku dapat diklik untuk melihat detailnya. Aplikasi juga dilengkapi dengan fitur pencarian untuk mempermudah pengguna dalam menemukan buku berdasarkan judul, penulis, atau kategori tertentu. Jika pengguna ingin menyimpan buku favorit, maka harus terlebih dahulu mendaftar akun melalui halaman registrasi, kemudian login. Setelah login, pengguna dapat menandai buku sebagai favorit dan melihat daftar favorit di halaman khusus.

Aplikasi ini juga mendukung fitur CRUD (Create, Read, Update, Delete) sehingga pengguna dapat menambahkan buku baru, mengedit buku yang sudah ada, maupun menghapus buku yang tidak lagi dibutuhkan. Semua fitur ini dibangun dengan struktur file yang terpisah sesuai dengan prinsip MVC agar lebih terorganisir. File tampilan berada di folder `views/`, logika aplikasi pada folder `Controller/`, dan pengolahan data di folder `Model/`. Adapun routing aplikasi diatur melalui file `router.php`, dan tampilan dibuat konsisten dengan menyertakan `header.php` dan `footer.php`.

## 👥 Anggota Kelompok dan Kontribusi

1. **Vera Amalia (202359201001)**  
Bertugas membuat `UserController` dan mengerjakan semua file tampilan pada folder `views/user/`, termasuk file `views/buku/create.php`, `views/buku/favorites.php`, dan `views/show-buku.php`. Ia juga mengembangkan `Model/User.php`, menangani error pada koneksi database yang awalnya tidak muncul, memperbaiki tampilan halaman `home.php` yang berantakan, serta menyusun laporan akhir proyek.

2. **Singgih Adi Nugroho (202359201011)**  
Bertanggung jawab atas pembuatan dan konfigurasi database (`data/init.sql`, `data/database.db`, dan `data/users.json`), membuat tampilan `views/buku/edit.php` dan `views/buku/detail.php`, memperbaiki `BukuController` yang sebelumnya tidak berfungsi, serta menggunakan laptopnya untuk menguji aplikasi dan mewakili kelompok dalam proses push ke GitHub.

3. **Lusiana Estela Rao (202359201037)**  
Mengembangkan `BukuController`, `Model/Buku.php`, dan halaman error `views/404.php` untuk menangani akses ke fitur atau halaman yang tidak ditemukan. Ia juga membuat `views/listing-buku.php` untuk menampilkan daftar semua buku, mengatur routing dengan `router.php`, dan berperan aktif dalam penyusunan laporan akhir.

4. **Krisologus Genesis Santiago Sentunu (202359201023)**  
Mengerjakan bagian desain antarmuka pengguna (UI) khususnya pada `views/style.css`, serta menyusun tampilan bagian atas halaman menggunakan `views/header.php` agar struktur halaman lebih konsisten.

5. **Novriadi N. Naibaho (202359201041)**  
Membuat halaman awal `index.php` dan halaman dashboard pengguna, serta mengembangkan bagian bawah halaman `views/footer.php` sebagai penutup layout halaman secara menyeluruh.

## 📄 Lisensi

Proyek ini dibuat untuk keperluan pembelajaran dan tugas akhir perkuliahan. Bebas digunakan dan dimodifikasi untuk keperluan pendidikan non-komersial.