<?php

require_once 'Models/User.php';

class UserControllers {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    // Tampilkan form pendaftaran
    public function showForm() {
        require_once 'View/user/form.php';
    }
    
    // Proses data pendaftaran
    public function processRegistration() {
        // Cek apakah data sudah disubmit
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=form');
            exit;
        }

        // Ambil semua data dari POST
        $data = [
            'nama' => htmlspecialchars($_POST['nama'] ?? ''),
            'email' => htmlspecialchars($_POST['email'] ?? ''),
            'no_hp' => htmlspecialchars($_POST['no_hp'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'tanggal_lahir' => htmlspecialchars($_POST['tanggal_lahir'] ?? ''),
            'jenis_kelamin' => htmlspecialchars($_POST['jenis_kelamin'] ?? ''),
            'provinsi' => htmlspecialchars($_POST['provinsi'] ?? ''),
            'kota' => htmlspecialchars($_POST['kota'] ?? ''),
            'alamat' => htmlspecialchars($_POST['alamat'] ?? ''),
            'jurusan' => htmlspecialchars($_POST['jurusan'] ?? ''),
            'alasan' => htmlspecialchars($_POST['alasan'] ?? ''),
            'minat' => isset($_POST['minat']) ? $_POST['minat'] : []
        ];

        // Validasi password menggunakan Model
        $passwordValidation = $this->userModel->validatePassword($data['password']);
        if (!$passwordValidation['valid']) {
            die("❌ ERROR: " . $passwordValidation['message']);
        }

        // Validasi foto menggunakan Model
        $photoValidation = $this->userModel->validatePhoto($_FILES['foto'] ?? null);
        if (!$photoValidation['valid']) {
            die("❌ ERROR: " . $photoValidation['message']);
        }

        // Upload foto menggunakan Model
        $photoResult = $this->userModel->uploadPhoto($_FILES['foto']);
        if (!$photoResult['success']) {
            die("❌ ERROR: " . $photoResult['message']);
        }
        
        $data['foto_name'] = $photoResult['filename'];
        $data['foto_path'] = $photoResult['path'];

        // Simpan signature menggunakan Model
        $signatureResult = $this->userModel->saveSignature($_POST['signature'] ?? '');
        if (!$signatureResult['success']) {
            die("❌ ERROR: " . $signatureResult['message']);
        }
        
        $data['signature'] = $signatureResult['path'];

        // Minat & Bakat (array to string)
        $data['minat_str'] = !empty($data['minat']) ? implode(', ', $data['minat']) : 'Tidak ada';

        // Format tanggal menggunakan Model
        $data['tanggal_lahir_formatted'] = $this->userModel->formatDate($data['tanggal_lahir']);

        // Hitung umur menggunakan Model
        $data['age'] = $this->userModel->calculateAge($data['tanggal_lahir']);

        // Simpan ke database menggunakan Model
        $saveResult = $this->userModel->saveToDatabase($data);
        if (!$saveResult['success']) {
            die("❌ ERROR: " . $saveResult['message']);
        }

        // Simpan ke session untuk backward compatibility
        $this->userModel->saveToSession($data);

        // Redirect ke thank you page
        header('Location: index.php?page=thank_you');
        exit;
    }
}
?>