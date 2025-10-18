<?php
session_start();

// Load Controllers
require_once 'Controllers/LoginControllers.php';
require_once 'Controllers/UserControllers.php';

// Inisialisasi controllers
$loginController = new LoginControllers();
$userController = new UserControllers();

// Ambil parameter page dari URL
$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// Routing berdasarkan page
switch ($page) {
    case 'login':
        // kalo uda login, redirect berdasarkan role
        if ($loginController->isLoggedIn()) {
            if ($loginController->isAdmin()) {
                header('Location: index.php?page=admin_dashboard');
            } else {
                header('Location: index.php?page=form');
            }
            exit;
        }
        
        // Jika ada POST request (proses login)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loginController->processLogin();
        } else {
            // Tampilkan form login
            $loginController->showLoginForm();
        }
        break;
    
    case 'register':
        // kalo uda login, redirect berdasarkan role
        if ($loginController->isLoggedIn()) {
            if ($loginController->isAdmin()) {
                header('Location: index.php?page=admin_dashboard');
            } else {
                header('Location: index.php?page=form');
            }
            exit;
        }
        
        // Jika ada POST request (proses register)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loginController->processRegister();
        } else {
            // Tampilkan form register
            $loginController->showRegisterForm();
        }
        break;
    
    case 'form':
        // Cek apakah user sudah login
        if (!$loginController->isLoggedIn()) {
            header('Location: index.php');
            exit;
        }
        
        // Admin tidak boleh akses form pendaftaran
        if ($loginController->isAdmin()) {
            header('Location: index.php?page=admin_dashboard');
            exit;
        }
        
        // Jika ada POST request (submit form pendaftaran)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->processRegistration();
        } else {
            // Tampilkan form pendaftaran mahasiswa
            $userController->showForm();
        }
        break;
    
    case 'admin_dashboard':
        
        if (!$loginController->isLoggedIn()) {
            header('Location: index.php');
            exit;
        }
        
        if (!$loginController->isAdmin()) {
            header('Location: index.php?page=form');
            exit;
        }
        
        $loginController->showAdminDashboard();
        break;
    
    case 'thank_you':
        
        if (!$loginController->isLoggedIn()) {
            header('Location: index.php');
            exit;
        }
        
        $loginController->showThankYouPage();
        break;
    
    case 'logout':
        $loginController->logout();
        break;
    
    default:
        header('Location: index.php');
        exit;
}
?>