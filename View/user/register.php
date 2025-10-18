<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Pendaftaran Mahasiswa</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
     <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/register.css">
  
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="header">
                <h2>📝 Register</h2>
                <p>Buat akun untuk akses sistem</p>
            </div>

            <div class="info-box">
                <p>💡 <strong>Info:</strong> Data lengkap akan diisi setelah login di form pendaftaran mahasiswa.</p>
            </div>

            <?php if (isset($_SESSION['register_error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['register_error']; 
                        unset($_SESSION['register_error']);
                    ?>
                </div>
            <?php endif; ?>

            <form action="index.php?page=register" method="POST" id="registerForm">
                <div class="form-group">
                    <label for="username">Username <span style="color: red;">*</span></label>
                    <input type="text" id="username" name="username" placeholder="Pilih username" required minlength="4">
                    <small>Minimal 4 karakter</small>
                </div>

                <div class="form-group">
                    <label for="password">Password <span style="color: red;">*</span></label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
                    <small>Minimal 6 karakter</small>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Konfirmasi Password <span style="color: red;">*</span></label>
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="Ketik ulang password" required minlength="6">
                    <small>Ketik ulang password yang sama</small>
                </div>

                <button type="submit" class="btn btn-primary">Daftar</button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="index.php">Login Sekarang</a>
            </div>
        </div>
    </div>

    <script>
        // Validasi password match
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirm').value;
            
            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Password dan Konfirmasi Password tidak sama!');
                return false;
            }
        });
    </script>
</body>
</html>