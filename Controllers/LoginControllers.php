<?php
// Controllers/LoginControllers.php
require_once 'Models/koneksi.php';

class LoginControllers {
    private $conn;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    // Tampilkan halaman login
    public function showLoginForm() {
        require_once 'View/user/login.php';
    }
    
    // Proses login dengan role
    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }
        
        $username = mysqli_real_escape_string($this->conn, $_POST['username']);
        $password = $_POST['password'];
        
        // Query cek user
        $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($this->conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            if ($password === $user['password']) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'] ? $user['name'] : $user['username'];
                $_SESSION['logged_in'] = true;
                
                // ROLE-BASED REDIRECT
                if ($user['role'] == 'admin') {
                    header('Location: index.php?page=admin_dashboard');
                } else {
                    header('Location: index.php?page=form');
                }
                exit;
            } else {
                $_SESSION['login_error'] = 'Password salah!';
                header('Location: index.php');
                exit;
            }
        } else {
            $_SESSION['login_error'] = 'Username tidak ditemukan!';
            header('Location: index.php');
            exit;
        }
    }
    
    // Proses register
    public function processRegister() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=register');
            exit;
        }
        
        $username = mysqli_real_escape_string($this->conn, $_POST['username']);
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];
        
        // Validasi username minimal 4 karakter
        if (strlen($username) < 4) {
            $_SESSION['register_error'] = 'Username minimal 4 karakter!';
            header('Location: index.php?page=register');
            exit;
        }
        
        // Validasi password minimal 6 karakter
        if (strlen($password) < 6) {
            $_SESSION['register_error'] = 'Password minimal 6 karakter!';
            header('Location: index.php?page=register');
            exit;
        }
        
        // Validasi password match
        if ($password !== $password_confirm) {
            $_SESSION['register_error'] = 'Password dan Konfirmasi Password tidak sama!';
            header('Location: index.php?page=register');
            exit;
        }
        
        // Cek apakah username sudah ada
        $check_query = "SELECT * FROM users WHERE username = '$username'";
        $check_result = mysqli_query($this->conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['register_error'] = 'Username sudah digunakan!';
            header('Location: index.php?page=register');
            exit;
        }
        
        // Insert user baru 
        $insert_query = "INSERT INTO users (username, password, role) 
                        VALUES ('$username', '$password', 'user')";
        
        if (mysqli_query($this->conn, $insert_query)) {
            $_SESSION['register_success'] = 'Registrasi berhasil! Silakan login.';
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['register_error'] = 'Gagal mendaftar: ' . mysqli_error($this->conn);
            header('Location: index.php?page=register');
            exit;
        }
    }
    
    // Tampilkan halaman register
    public function showRegisterForm() {
        require_once 'View/user/register.php';
    }

    public function showAdminDashboard() {
        require_once 'View/user/hasil.php';
    }
    
    public function showThankYouPage() {
        require_once 'View/user/thank_you.php';
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
    
    // Cek apakah user sudah login
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    // Cek apakah user adalah admin
    public function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
}
?>