<?php
require_once 'Model/Buku.php';

class BukuController
{
    private $model;

    public function __construct()
    {
        $this->model = new Buku();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        $query = $_GET['q'] ?? '';
        $onlyFavorite = isset($_GET['favorite']);
        $favorites = $_SESSION['favorites'] ?? [];

        $userId = $_SESSION['user']['id'] ?? null;
        if (!$userId) {
            include 'views/unauthorized.php';
            return;
        }

        $buku = $query ? $this->model->search($query, $userId) : $this->model->getAllByUser($userId);

        if ($onlyFavorite) {
            $buku = array_filter($buku, function ($item) use ($favorites) {
                return in_array($item['id'], $favorites);
            });
        }

        include 'views/listing-buku.php';
    }

    public function show($id = null)
    {
        $id = $id ?? $_GET['id'] ?? null;
        if (!$id) {
            include 'views/404.php';
            return;
        }

        $buku = $this->model->findById($id);
        if ($buku) {
            include 'views/buku/detail.php';
        } else {
            include 'views/404.php';
        }
    }

    public function create()
    {
        include 'views/buku/create.php';
    }

    public function store()
    {
        if (isset($_POST['batal'])) {
            header('Location: index.php?controller=buku&action=index');
            exit;
        }

        $userId = $_SESSION['user']['id'] ?? null;
        if (!$userId) {
            include 'views/unauthorized.php';
            return;
        }

        $data = [
            'judul'    => $_POST['judul'] ?? '',
            'penulis'  => $_POST['penulis'] ?? '',
            'kategori' => $_POST['kategori'] ?? '',
            'isi'      => $_POST['isi'] ?? '',
            'user_id'  => $userId
        ];

        $this->model->create($data);
        header('Location: index.php?controller=buku&action=index');
        exit;
    }

    public function edit($id = null)
    {
        $id = $id ?? $_GET['id'] ?? null;
        if (!$id) {
            include 'views/404.php';
            return;
        }

        $buku = $this->model->findById($id);
        if (!$buku || $buku['user_id'] != ($_SESSION['user']['id'] ?? null)) {
            include 'views/404.php';
            return;
        }

        include 'views/buku/edit.php';
    }

    public function update($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=buku&action=index');
            exit;
        }

        if (isset($_POST['batal'])) {
            header('Location: index.php?controller=buku&action=index');
            exit;
        }

        $id = $id ?? $_GET['id'] ?? $_POST['id'] ?? null;
        if (!$id) {
            include 'views/404.php';
            return;
        }

        $buku = $this->model->findById($id);
        if (!$buku || $buku['user_id'] != ($_SESSION['user']['id'] ?? null)) {
            include 'views/404.php';
            return;
        }

        $data = [
            'judul'    => $_POST['judul'] ?? '',
            'penulis'  => $_POST['penulis'] ?? '',
            'kategori' => $_POST['kategori'] ?? '',
            'isi'      => $_POST['isi'] ?? ''
        ];

        $this->model->update($id, $data);
        header('Location: index.php?controller=buku&action=index');
        exit;
    }

    public function delete($id = null)
    {
        $id = $id ?? $_GET['id'] ?? null;
        if ($id) {
            $buku = $this->model->findById($id);
            if ($buku && $buku['user_id'] == ($_SESSION['user']['id'] ?? null)) {
                $this->model->delete($id);
            }
        }

        header('Location: index.php?controller=buku&action=index');
        exit;
    }

    public function toggleFavorite($id = null)
    {
        $id = $id ?? $_GET['id'] ?? null;
        if (!$id) return;

        if (!isset($_SESSION['favorites'])) {
            $_SESSION['favorites'] = [];
        }

        if (in_array($id, $_SESSION['favorites'])) {
            $_SESSION['favorites'] = array_values(array_diff($_SESSION['favorites'], [$id]));
        } else {
            $_SESSION['favorites'][] = $id;
        }

        $redirect = 'index.php?controller=buku&action=index';
        if (isset($_GET['favorite'])) {
            $redirect .= '&favorite=1';
        }
        if (isset($_GET['q'])) {
            $redirect .= '&q=' . urlencode($_GET['q']);
        }

        header("Location: $redirect");
        exit;
    }
}