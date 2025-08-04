<?php
ini_set('session.cookie_lifetime', 0); 
session_start();

require_once 'controller/BukuController.php';
require_once 'controller/UserController.php';

$session_timeout = 900;

if (isset($_SESSION['user'])) {
    if (!isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = time();
    } elseif (time() - $_SESSION['last_activity'] > $session_timeout) {
        session_unset();
        session_destroy();
        header("Location: index.php?controller=user&action=login&timeout=1");
        exit;
    } else {
        $_SESSION['last_activity'] = time();
    }
}

$controller = $_GET['controller'] ?? 'user';
$action     = $_GET['action'] ?? 'login';

$publicRoutes = [
    'user' => ['login', 'register']
];

$isPublic = isset($publicRoutes[$controller]) && in_array($action, $publicRoutes[$controller]);
if (!isset($_SESSION['user']) && !$isPublic) {
    header("Location: index.php?controller=user&action=login");
    exit;
}

switch ($controller) {
    case 'buku':
        $ctrl = new BukuController();
        switch ($action) {
            case 'index':
                $ctrl->index();
                break;
            case 'show':
                if (isset($_GET['id'])) {
                    $ctrl->show($_GET['id']);
                } else {
                    include 'views/404.php';
                }
                break;
            case 'create':
                $ctrl->create();
                break;
            case 'store':
                $ctrl->store();
                break;
            case 'edit':
                if (isset($_GET['id'])) {
                    $ctrl->edit($_GET['id']);
                } else {
                    include 'views/404.php';
                }
                break;
            case 'update':
                if (isset($_POST['id'])) {
                    $ctrl->update($_POST['id']);
                } else {
                    include 'views/404.php';
                }
                break;
            case 'delete':
                if (isset($_GET['id'])) {
                    $ctrl->delete($_GET['id']);
                } else {
                    include 'views/404.php';
                }
                break;
            case 'toggleFavorite':
                if (isset($_GET['id'])) {
                    $ctrl->toggleFavorite($_GET['id']);
                } else {
                    include 'views/404.php';
                }
                break;
            case 'favorites':
                $ctrl->favorites();
                break;
            default:
                include 'views/404.php';
                break;
        }
        break;

    case 'user':
        $userController = new UserController();
        switch ($action) {
            case 'login':
                $userController->login();
                break;
            case 'register':
                $userController->register();
                break;
            case 'logout':
                $userController->logout();
                break;
            default:
                include 'views/404.php';
                break;
        }
        break;

    default:
        include 'views/404.php';
        break;
}