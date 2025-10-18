// ==========================================
// 1. CHAIN COMBO (Ajax) - API
// ==========================================
 
$(document).ready(function () {
    // 1. Load daftar provinsi
    $.ajax({
        url: "https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json",
        type: "GET",
        dataType: "json",
        success: function (provinsiList) {
            $.each(provinsiList, function (index, prov) {
                // Simpan nama provinsi sebagai value, bukan ID
                $('#provinsi').append('<option value="' + prov.name + '">' + prov.name + '</option>');
            });
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Gagal load data provinsi!'
            });
        }
    });

    // 2. Load kabupaten/kota sesuai provinsi

    // mapping nama provinsi ke ID untuk API
    var provinsiMap = {};
    
    $.ajax({
        url: "https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json",
        type: "GET",
        dataType: "json",
        success: function (provinsiList) {
            $.each(provinsiList, function (index, prov) {
                provinsiMap[prov.name] = prov.id;
            });
        }
    });

    $('#provinsi').change(function () {
        var provinsiName = $(this).val();
        var provinsiId = provinsiMap[provinsiName];
        $('#kota').empty();

        if (provinsiId) {
            $.ajax({
                url: "https://www.emsifa.com/api-wilayah-indonesia/api/regencies/" + provinsiId + ".json",
                type: "GET",
                dataType: "json",
                success: function (kotaList) {
                    $('#kota').append('<option value="">-- Pilih Kota/Kabupaten --</option>');
                    $.each(kotaList, function (index, kota) {
                        // Simpan nama kota sebagai value, bukan ID
                        $('#kota').append('<option value="' + kota.name + '">' + kota.name + '</option>');
                    });
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Gagal load data kota!'
                    });
                }
            });
        } else {
            $('#kota').append('<option value="">-- Pilih Provinsi Dulu --</option>');
        }
    });
});

// ==========================================
// 2. PREVIEW FOTO
// ==========================================
document.getElementById('foto').addEventListener('change', function(e) {
    var file = e.target.files[0];
    
    if (file) {
        // Validasi ukuran (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'warning',
                title: 'File Terlalu Besar!',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#667eea'
            });
            this.value = '';
            return;
        }
        
        // Validasi tipe file
        if (!file.type.match('image.*')) {
            Swal.fire({
                icon: 'warning',
                title: 'File Tidak Valid!',
                text: 'File harus berupa gambar (JPG, PNG, JPEG)',
                confirmButtonColor: '#667eea'
            });
            this.value = '';
            return;
        }
        
        // Preview image
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photoPreview').src = e.target.result;
            document.getElementById('photoPreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

// ==========================================
// 3. CANVAS TANDA TANGAN
// ==========================================
var canvas = document.getElementById('signatureCanvas');
var ctx = canvas.getContext('2d');
var isDrawing = false;

// Set background
ctx.fillStyle = '#ffffff';
ctx.fillRect(0, 0, canvas.width, canvas.height);
ctx.fillStyle = '#999';
ctx.font = '18px Arial';

// Mouse events
canvas.addEventListener('mousedown', function(e) {
    isDrawing = true;
    var rect = canvas.getBoundingClientRect();
    ctx.beginPath();
    ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
});

canvas.addEventListener('mousemove', function(e) {
    if (isDrawing) {
        var rect = canvas.getBoundingClientRect();
        ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.stroke();
    }
});

canvas.addEventListener('mouseup', function() {
    isDrawing = false;
});

canvas.addEventListener('mouseout', function() {
    isDrawing = false;
});

// Touch support
canvas.addEventListener('touchstart', function(e) {
    e.preventDefault();
    isDrawing = true;
    var rect = canvas.getBoundingClientRect();
    var touch = e.touches[0];
    ctx.beginPath();
    ctx.moveTo(touch.clientX - rect.left, touch.clientY - rect.top);
});

canvas.addEventListener('touchmove', function(e) {
    e.preventDefault();
    if (isDrawing) {
        var rect = canvas.getBoundingClientRect();
        var touch = e.touches[0];
        ctx.lineTo(touch.clientX - rect.left, touch.clientY - rect.top);
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.stroke();
    }
});

canvas.addEventListener('touchend', function(e) {
    e.preventDefault();
    isDrawing = false;
});

function clearSignature() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = '#999';
    ctx.font = '18px Arial';
    document.getElementById('signatureData').value = '';
    
    Swal.fire({
        icon: 'info',
        title: 'Tanda Tangan Dihapus',
        text: 'Canvas sudah dibersihkan',
        timer: 1500,
        showConfirmButton: false
    });
}

function saveSignature() {
    var dataURL = canvas.toDataURL('image/png');
    document.getElementById('signatureData').value = dataURL;
    
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Tanda tangan berhasil disimpan!',
        confirmButtonColor: '#667eea',
        timer: 2000
    });
}

// ==========================================
// 4. VALIDASI FORM SEBELUM SUBMIT
// ==========================================
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    // Cek tanda tangan
    var signature = document.getElementById('signatureData').value;
    if (!signature) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Tanda Tangan Belum Dibuat!',
            text: 'Silakan buat tanda tangan digital terlebih dahulu!',
            confirmButtonColor: '#667eea'
        });
        return false;
    }
    
    // Cek foto
    var foto = document.getElementById('foto').value;
    if (!foto) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Foto Belum Diupload!',
            text: 'Silakan upload foto profil terlebih dahulu!',
            confirmButtonColor: '#667eea'
        });
        return false;
    }
    
    Swal.fire({
        title: 'Memproses Data...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
});