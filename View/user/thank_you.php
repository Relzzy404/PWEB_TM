<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
     <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/thankyou.css">
   
</head>
<body>
    <div class="container">
        <div class="success-icon">✅</div>
        
        <h1>Pendaftaran Berhasil!</h1>
        <p class="subtitle">Data Anda telah berhasil tersimpan dalam sistem</p>

        <div class="user-info">
            <p>Terdaftar atas nama: <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong></p>
        </div>

        <div class="info-box">
            <h3>📋 Informasi</h3>
            <p>
                Terima kasih telah melengkapi data pendaftaran mahasiswa. 
                Data Anda telah tersimpan dan akan diproses oleh admin. 
                Silakan logout dari sistem untuk keamanan akun Anda.
            </p>
        </div>

        <a href="index.php?page=logout" class="btn-logout">
            🚪 Logout
        </a>

        <p class="footer-text">
            © <?php echo date('Y'); ?> Sistem Pendaftaran Mahasiswa
        </p>
    </div>
</body>
</html>