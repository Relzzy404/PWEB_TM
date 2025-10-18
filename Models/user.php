<?php

require_once 'Models/koneksi.php';

class User {
    private $conn;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    // Validasi password (minimal 6 karakter, ada huruf dan angka)
    public function validatePassword($password) {
        if (strlen($password) < 6) {
            return ['valid' => false, 'message' => 'Password minimal 6 karakter'];
        }
        
        if (!preg_match('/[A-Za-z]/', $password)) {
            return ['valid' => false, 'message' => 'Password harus mengandung huruf'];
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            return ['valid' => false, 'message' => 'Password harus mengandung angka'];
        }
        
        return ['valid' => true];
    }
    
    // Validasi foto
    public function validatePhoto($file) {
        // Cek apakah ada file
        if (!isset($file) || $file['error'] !== 0) {
            return ['valid' => false, 'message' => 'Foto wajib diupload'];
        }
        
        // Cek ukuran (max 2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            return ['valid' => false, 'message' => 'Ukuran foto maksimal 2MB'];
        }
        
        // Cek tipe file
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file['type'], $allowed_types)) {
            return ['valid' => false, 'message' => 'Format foto harus JPG, JPEG, atau PNG'];
        }
        
        return ['valid' => true];
    }
    
    // Upload foto
    public function uploadPhoto($file) {
        $upload_dir = 'Upload/';
        
    
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Generate nama file unik
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $file_name = 'foto_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;
        
        // Upload file
        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            return [
                'success' => true,
                'filename' => $file_name,
                'path' => $file_path
            ];
        }
        
        return ['success' => false, 'message' => 'Gagal upload foto'];
    }
    
    // Simpan signature (base64 ke file)
    public function saveSignature($signatureData) {
        // Cek apakah ada data signature
        if (empty($signatureData)) {
            return ['success' => false, 'message' => 'Tanda tangan wajib diisi'];
        }
        
        $upload_dir = 'Upload/signatures/';
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Decode base64
        $image = str_replace('data:image/png;base64,', '', $signatureData);
        $image = str_replace(' ', '+', $image);
        $data = base64_decode($image);
        
        // Generate nama file
        $file_name = 'signature_' . time() . '_' . rand(1000, 9999) . '.png';
        $file_path = $upload_dir . $file_name;
        
        // Simpan file
        if (file_put_contents($file_path, $data)) {
            return [
                'success' => true,
                'filename' => $file_name,
                'path' => $file_path
            ];
        }
        
        return ['success' => false, 'message' => 'Gagal menyimpan tanda tangan'];
    }
    
    // Format tanggal
    public function formatDate($date) {
        return date('d F Y', strtotime($date));
    }
    
    // Hitung umur
    public function calculateAge($birthDate) {
        $birth = new DateTime($birthDate);
        $today = new DateTime();
        return $today->diff($birth)->y;
    }
    
    // Simpan data mahasiswa ke database DAN update user
    public function saveToDatabase($data) {
        $user_id = $_SESSION['user_id'];
        
        // Escape data untuk keamanan
        $nama = mysqli_real_escape_string($this->conn, $data['nama']);
        $email = mysqli_real_escape_string($this->conn, $data['email']);
        $no_hp = mysqli_real_escape_string($this->conn, $data['no_hp']);
        $tanggal_lahir = mysqli_real_escape_string($this->conn, $data['tanggal_lahir']);
        $jenis_kelamin = mysqli_real_escape_string($this->conn, $data['jenis_kelamin']);
        $provinsi = mysqli_real_escape_string($this->conn, $data['provinsi']);
        $kota = mysqli_real_escape_string($this->conn, $data['kota']);
        $alamat = mysqli_real_escape_string($this->conn, $data['alamat']);
        $jurusan = mysqli_real_escape_string($this->conn, $data['jurusan']);
        $alasan = mysqli_real_escape_string($this->conn, $data['alasan']);
        $minat_str = mysqli_real_escape_string($this->conn, $data['minat_str']);
        $foto_path = mysqli_real_escape_string($this->conn, $data['foto_path']);
        $signature = mysqli_real_escape_string($this->conn, $data['signature']);
        
        // 1. UPDATE tabel users dengan name & email dari form pendaftaran
        $update_user_query = "UPDATE users 
                             SET name = '$nama', 
                                 email = '$email' 
                             WHERE id = '$user_id'";
        
        if (!mysqli_query($this->conn, $update_user_query)) {
            return [
                'success' => false,
                'message' => 'Gagal update data user: ' . mysqli_error($this->conn)
            ];
        }
        
        // Update session name
        $_SESSION['name'] = $nama;
        
        // 2. INSERT data mahasiswa
        $insert_mahasiswa_query = "INSERT INTO mahasiswa (
            user_id, nama, email, no_hp, tanggal_lahir, jenis_kelamin, 
            provinsi, kota, alamat, jurusan, alasan, minat, 
            foto_path, signature_path
        ) VALUES (
            '$user_id',
            '$nama',
            '$email',
            '$no_hp',
            '$tanggal_lahir',
            '$jenis_kelamin',
            '$provinsi',
            '$kota',
            '$alamat',
            '$jurusan',
            '$alasan',
            '$minat_str',
            '$foto_path',
            '$signature'
        )";
        
        if (mysqli_query($this->conn, $insert_mahasiswa_query)) {
            return [
                'success' => true,
                'id' => mysqli_insert_id($this->conn)
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Gagal menyimpan data mahasiswa: ' . mysqli_error($this->conn)
        ];
    }
    
    // Simpan data ke session (untuk backward compatibility)
    public function saveToSession($data) {
        $_SESSION['user_data'] = $data;
        return true;
    }
    
    // Ambil data dari session
    public function getFromSession() {
        return isset($_SESSION['user_data']) ? $_SESSION['user_data'] : null;
    }
    
    // Ambil semua data mahasiswa
    public function getAllMahasiswa() {
        $query = "SELECT m.*, u.username 
                  FROM mahasiswa m 
                  LEFT JOIN users u ON m.user_id = u.id 
                  ORDER BY m.created_at DESC";
        
        $result = mysqli_query($this->conn, $query);
        
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        
        return $data;
    }
}
?>