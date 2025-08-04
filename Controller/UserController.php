<?php
class UserController
{
    private $db;

    public function __construct()
    {
        $this->db = new SQLite3('data/database.db');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login()
    {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?controller=buku&action=index');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindValue(':email', $email, SQLITE3_TEXT);
            $result = $stmt->execute();
            $user = $result->fetchArray(SQLITE3_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nama' => $user['nama'],
                    'email' => $user['email']
                ];
                header('Location: index.php?controller=buku&action=index');
                exit;
            } else {
                $error = "❌ Email atau password salah.";
            }
        }

        include 'views/user/login.php';
    }

    public function register()
    {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?controller=buku&action=index');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validasi input
            if (!$nama || !$email || !$password) {
                $error = "⚠️ Semua field wajib diisi.";
                include 'views/user/register.php';
                return;
            }

            // Cek apakah email sudah terdaftar
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->bindValue(':email', $email, SQLITE3_TEXT);
            $existing = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

            if ($existing) {
                $error = "⚠️ Email sudah terdaftar.";
                include 'views/user/register.php';
                return;
            }

            // Simpan user baru
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("
                INSERT INTO users (nama, email, password)
                VALUES (:nama, :email, :password)
            ");
            $stmt->bindValue(':nama', $nama, SQLITE3_TEXT);
            $stmt->bindValue(':email', $email, SQLITE3_TEXT);
            $stmt->bindValue(':password', $hashedPassword, SQLITE3_TEXT);

            if ($stmt->execute()) {
                $userId = $this->db->lastInsertRowID();
                $_SESSION['user'] = [
                    'id' => $userId,
                    'nama' => $nama,
                    'email' => $email
                ];
                header('Location: index.php?controller=buku&action=index');
                exit;
            } else {
                $error = "❌ Gagal mendaftar, coba lagi.";
            }
        }

        include 'views/user/register.php';
    }

    public function logout()
    {
        session_destroy();
        header('Location: index.php?controller=user&action=login');
        exit;
    }
}