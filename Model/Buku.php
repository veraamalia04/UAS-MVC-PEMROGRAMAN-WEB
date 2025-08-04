<?php

class Buku
{
    private $db;

    public function __construct()
    {
        $this->db = new SQLite3('data/database.db');
        $this->initTable();
    }

    private function initTable()
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS buku (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                judul TEXT NOT NULL,
                penulis TEXT NOT NULL,
                kategori TEXT NOT NULL,
                isi TEXT,
                user_id INTEGER,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
    }

    public function getAll()
    {
        $result = $this->db->query("SELECT * FROM buku ORDER BY id DESC");
        $buku = [];

        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $buku[] = $row;
        }

        return $buku;
    }

    public function getAllByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE user_id = :uid ORDER BY id DESC");
        $stmt->bindValue(':uid', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();

        $buku = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $buku[] = $row;
        }

        return $buku;
    }

    public function search($keyword, $userId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM buku
            WHERE user_id = :uid AND (
                judul LIKE :q OR penulis LIKE :q OR kategori LIKE :q
            )
            ORDER BY id DESC
        ");
        $stmt->bindValue(':uid', $userId, SQLITE3_INTEGER);
        $stmt->bindValue(':q', "%$keyword%", SQLITE3_TEXT);
        $result = $stmt->execute();

        $buku = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $buku[] = $row;
        }

        return $buku;
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

        return $result ?: null;
    }

    public function create($data)
    {
        if (!$this->isValid($data) || !isset($data['user_id'])) return false;

        $stmt = $this->db->prepare("
            INSERT INTO buku (judul, penulis, kategori, isi, user_id)
            VALUES (:judul, :penulis, :kategori, :isi, :uid)
        ");
        $stmt->bindValue(':judul', $data['judul'], SQLITE3_TEXT);
        $stmt->bindValue(':penulis', $data['penulis'], SQLITE3_TEXT);
        $stmt->bindValue(':kategori', $data['kategori'], SQLITE3_TEXT);
        $stmt->bindValue(':isi', $data['isi'], SQLITE3_TEXT);
        $stmt->bindValue(':uid', $data['user_id'], SQLITE3_INTEGER);

        return $stmt->execute();
    }

    public function update($id, $data)
    {
        if (!$this->isValid($data)) return false;

        $stmt = $this->db->prepare("
            UPDATE buku
            SET judul = :judul,
                penulis = :penulis,
                kategori = :kategori,
                isi = :isi
            WHERE id = :id
        ");
        $stmt->bindValue(':judul', $data['judul'], SQLITE3_TEXT);
        $stmt->bindValue(':penulis', $data['penulis'], SQLITE3_TEXT);
        $stmt->bindValue(':kategori', $data['kategori'], SQLITE3_TEXT);
        $stmt->bindValue(':isi', $data['isi'], SQLITE3_TEXT);
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);

        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);

        return $stmt->execute();
    }

    private function isValid($data)
    {
        return isset($data['judul'], $data['penulis'], $data['kategori']);
    }
}