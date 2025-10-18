<?php

require_once 'Models/User.php';
$userModel = new User();
$allMahasiswa = $userModel->getAllMahasiswa();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Data Mahasiswa</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/hasil.css">
    
</head>


<body>
    <!-- Logout Section -->
    <div class="logout-section">
        <div class="user-info-box">
            <div>
                <div style="font-size: 12px; color: #999;">Selamat datang,</div>
                <div class="user-name">
                    <?php echo $_SESSION['name']; ?>
                    <span class="admin-badge">ADMIN</span>
                </div>
            </div>
            <a href="index.php?page=logout" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="main-container">
        <!-- HEADER -->
        <div class="header-section">
            <h1> ADMIN DASHBOARD</h1>
            <p>Data Mahasiswa Terdaftar</p>
        </div>

        <!-- DATA TABLE -->
        <div class="card-custom">
            <h3 class="section-title">📊 Daftar Semua Mahasiswa</h3>
            
            <table id="dataTable" class="table table-striped table-hover table-bordered" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Kota</th>
                        <th>Tanggal Daftar</th>
                        <th>Data Lengkap</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($allMahasiswa) > 0): ?>
                        <?php foreach ($allMahasiswa as $index => $mhs): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><strong><?php echo htmlspecialchars($mhs['nama']); ?></strong></td>
                                <td><?php echo htmlspecialchars($mhs['email']); ?></td>
                                <td><?php echo htmlspecialchars($mhs['jurusan']); ?></td>
                                <td><?php echo htmlspecialchars($mhs['kota']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($mhs['created_at'])); ?></td>
                                <td>
                                    <button class="btn-detail" onclick='showDetail(<?php echo json_encode($mhs); ?>)'>
                                        👁️ Detail
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data mahasiswa</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL DETAIL -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">📋 Detail Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="printDetail()">🖨️ Print</button>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'csv',
                        text: '📊 CSV',
                        className: 'btn btn-success btn-sm'
                    },
                    {
                        extend: 'excel',
                        text: '📗 Excel',
                        className: 'btn btn-success btn-sm'
                    },
                    {
                        extend: 'pdf',
                        text: '📕 PDF',
                        className: 'btn btn-danger btn-sm'
                    },
                    {
                        extend: 'print',
                        text: '🖨️ Print',
                        className: 'btn btn-info btn-sm'
                    }
                ],
                language: {
                    search: "🔍 Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        first: "⏮️",
                        last: "⏭️",
                        next: "▶️",
                        previous: "◀️"
                    }
                },
                pageLength: 10,
                order: [[5, 'desc']], // Urutkan berdasarkan tanggal terbaru
                responsive: true
            });
        });

        // Function untuk menampilkan detail di modal
        function showDetail(data) {
            // Hitung umur
            const birthDate = new Date(data.tanggal_lahir);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            // Format tanggal
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const tanggalLahirFormatted = birthDate.toLocaleDateString('id-ID', options);

            const content = `
                <div class="detail-section">
                    <h5>📷 Foto Profil</h5>
                    <img src="${data.foto_path}" alt="Foto ${data.nama}" class="detail-photo" onerror="this.src='https://via.placeholder.com/200?text=No+Photo'">
                </div>

                <div class="detail-section">
                    <h5>👤 Data Pribadi</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Nama Lengkap</div>
                            <div class="detail-value">${data.nama}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">${data.email}</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">No. HP</div>
                            <div class="detail-value">${data.no_hp}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Jenis Kelamin</div>
                            <div class="detail-value">${data.jenis_kelamin}</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Tanggal Lahir</div>
                            <div class="detail-value">${tanggalLahirFormatted} (${age} tahun)</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Jurusan</div>
                            <div class="detail-value">${data.jurusan}</div>
                        </div>
                    </div>
                </div>

                <div class="detail-section">
                    <h5>📍 Alamat</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Provinsi</div>
                            <div class="detail-value">${data.provinsi}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Kota/Kabupaten</div>
                            <div class="detail-value">${data.kota}</div>
                        </div>
                    </div>
                    ${data.alamat ? `
                    <div class="detail-label">Alamat Lengkap</div>
                    <div class="detail-value">${data.alamat}</div>
                    ` : ''}
                </div>

                <div class="detail-section">
                    <h5>⚡ Minat & Bakat</h5>
                    <div class="detail-value">${data.minat || 'Tidak ada'}</div>
                </div>

                ${data.alasan ? `
                <div class="detail-section">
                    <h5>💬 Alasan Memilih Kampus</h5>
                    <div class="detail-value">${data.alasan}</div>
                </div>
                ` : ''}

                <div class="detail-section">
                    <h5>✍️ Tanda Tangan Digital</h5>
                    <img src="${data.signature_path}" alt="Tanda Tangan" class="detail-signature" onerror="this.src='https://via.placeholder.com/400x150?text=No+Signature'">
                    <p class="text-center mt-2" style="color: #666; font-size: 12px;">Tanda tangan di atas sah dan mengikat</p>
                </div>
            `;

            document.getElementById('modalContent').innerHTML = content;
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
            modal.show();
        }

        function printDetail() {
            const content = document.getElementById('modalContent').innerHTML;
            const printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Detail Mahasiswa</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('body { font-family: Arial, sans-serif; padding: 20px; }');
            printWindow.document.write('.detail-photo { max-width: 200px; display: block; margin: 20px auto; }');
            printWindow.document.write('.detail-signature { max-width: 400px; display: block; margin: 20px auto; }');
            printWindow.document.write('.detail-label { font-weight: bold; color: #667eea; margin-top: 10px; }');
            printWindow.document.write('.detail-value { margin-bottom: 10px; padding: 5px; background: #f8f9fa; }');
            printWindow.document.write('.detail-section { margin-bottom: 20px; }');
            printWindow.document.write('.detail-section h5 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 5px; }');
            printWindow.document.write('</style></head><body>');
            printWindow.document.write(content);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
    </script>
</body>
</html>