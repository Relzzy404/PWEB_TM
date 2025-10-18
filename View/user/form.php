<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Mahasiswa</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/form.css">

    <style>
        
    </style>
</head>
<body>
    <!-- Logout Section -->
    <div class="logout-section">
        <div class="user-info-box">
            <div>
                <div style="font-size: 12px; color: #999;">Selamat datang,</div>
                <div class="user-name"><?php echo $_SESSION['name']; ?></div>
            </div>
            <a href="index.php?page=logout" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="main-container">
        <div class="card-custom">
            <!-- HEADER -->
            <div class="header-section">
                <h1>📚 PENDAFTARAN MAHASISWA </h1>
            </div>

            <!-- FORM -->
            <form action="index.php?page=form" method="POST" enctype="multipart/form-data" id="registrationForm">
                <!-- SECTION: Data Pribadi -->
                <h5 class="section-title">👤 Data Pribadi</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="required-star">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>
                </div>
          
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="required-star">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor HP <span class="required-star">*</span></label>
                        <input type="number" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password <span class="required-star">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    <small class="text-muted">Password harus terdiri dari angka dan huruf serta minimal 6 karakter</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir <span class="required-star">*</span></label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin <span class="required-star">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-Laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- SECTION: Alamat (CHAIN COMBO) -->
                <h5 class="section-title">📍 Alamat Lengkap</h5>
              
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Provinsi <span class="required-star">*</span></label>
                        <select name="provinsi" id="provinsi" class="form-select" required>
                            <option value="">-- Pilih Provinsi --</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kota/Kabupaten <span class="required-star">*</span></label>
                        <select name="kota" id="kota" class="form-select" required>
                            <option value="">-- Pilih Provinsi Dulu --</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan"></textarea>
                </div>

                <!-- SECTION: Data Akademik -->
                <h5 class="section-title">🎓 Data Akademik</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jurusan <span class="required-star">*</span></label>
                        <select name="jurusan" class="form-select" required>
                            <option value="">-- Pilih Fakultas --</option>
                            <option value="Informatika">Fakultas Ilmu Komputer</option>
                            <option value="Sistem Informasi">Fakultas Hukum</option>
                            <option value="Teknologi Informasi">Fakultas Kedokteran</option>
                            <option value="Teknologi Informasi">Fakultas Kedokteran Gigi</option>
                            <option value="Teknologi Informasi">Fakultas Keguruan dan Ilmu Pendidikan</option>
                            <option value="Teknologi Informasi">Fakultas Ilmu Sosial dan Politik</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alasan Memilih Kampus Ini</label>
                    <textarea name="alasan" class="form-control" rows="4" placeholder="Jelaskan alasan Anda memilih kampus ini..."></textarea>
                </div>

                <!-- SECTION: Minat & Bakat (Checkbox) -->
                <h5 class="section-title">⚡ Minat & Bakat</h5>
                
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat[]" value="Olahraga" id="olahraga">
                        <label class="form-check-label" for="olahraga">Olahraga</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat[]" value="Seni" id="seni">
                        <label class="form-check-label" for="seni">Seni</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat[]" value="Teknologi" id="teknologi">
                        <label class="form-check-label" for="teknologi">Teknologi</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="minat[]" value="Organisasi" id="organisasi">
                        <label class="form-check-label" for="organisasi">Organisasi</label>
                    </div>
                </div>

                <!-- SECTION: Upload Foto -->
                <h5 class="section-title">📷 Upload Foto Profil</h5>
                
                <div class="mb-3">
                    <div class="photo-upload-area" onclick="document.getElementById('foto').click()">
                        <h4 style="color: #667eea;">📸 Klik untuk Upload Foto</h4>
                        <p class="mb-0">Format: JPG, PNG, JPEG (Max: 2MB)</p>
                        <img id="photoPreview" class="photo-preview" alt="Preview">
                    </div>
                    <input type="file" name="foto" id="foto" class="d-none" accept="image/*" required>
                </div>

                <!-- SECTION: Tanda Tangan Digital (Canvas) -->
                <h5 class="section-title">✍️ Tanda Tangan Digital</h5>
                
                <div class="signature-canvas-container mb-4">
                    <p class="mb-3">Gunakan mouse atau jari untuk membuat tanda tangan</p>
                    <canvas id="signatureCanvas" width="600" height="200"></canvas>
                    <div class="mt-3">
                        <button type="button" class="btn btn-danger btn-sm" onclick="clearSignature()"> Hapus</button>
                        <button type="button" class="btn btn-success btn-sm" onclick="saveSignature()"> Simpan TTD</button>
                    </div>
                    <input type="hidden" name="signature" id="signatureData" required>
                </div>

                <!-- SUBMIT BUTTON -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-custom">
                         SUBMIT DATA
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

     <!-- Custom JavaScript -->
    <script src="assets/script.js"></script>
    
</body>
</html>