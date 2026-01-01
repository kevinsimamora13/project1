<?php
session_start();
if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit;
}
$pelanggan = $_SESSION['pelanggan'];

// Tentukan mode (tampil atau edit)
$mode = $_GET['mode'] ?? 'tampil'; // Default tampil

// Simpan perubahan jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    // Update data (simulasi)
    $_SESSION['pelanggan']['nama'] = $_POST['nama'];
    $_SESSION['pelanggan']['alamat'] = $_POST['alamat'];
    $_SESSION['pelanggan']['telepon'] = $_POST['telepon'];
    
    // Set pesan sukses dan kembali ke mode tampil
    $pesan_sukses = 'Profil berhasil diperbarui!';
    $mode = 'tampil';
    
    // Refresh data
    $pelanggan = $_SESSION['pelanggan'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Toko Kita</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Segoe UI',Tahoma,Geneva,sans-serif;background:#f5f9fc;min-height:100vh;color:#333;}
        
        /* Header */
        .header{background:linear-gradient(135deg,#007bff,#0056b3);color:white;padding:20px 30px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 12px rgba(0,123,255,0.15);}
        .header h1{font-size:24px;display:flex;align-items:center;gap:10px;}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:12px 25px;border-radius:25px;text-decoration:none;font-weight:600;transition:all 0.3s;border:none;cursor:pointer;font-size:15px;}
        .btn-primary{background:#007bff;color:white;}
        .btn-primary:hover{background:#0056b3;transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,123,255,0.2);}
        .btn-secondary{background:#f8f9fa;color:#495057;border:1px solid #dee2e6;}
        .btn-secondary:hover{background:#e9ecef;transform:translateY(-2px);}
        .btn-edit{background:#28a745;color:white;margin-top:30px;}
        .btn-edit:hover{background:#218838;transform:translateY(-2px);}
        
        /* Hero */
        .hero{padding:40px 20px;text-align:center;}
        .welcome-card{max-width:600px;margin:0 auto;background:white;padding:30px;border-radius:16px;box-shadow:0 8px 20px rgba(0,0,0,0.08);}
        .avatar{width:100px;height:100px;background:linear-gradient(135deg,#007bff,#0056b3);border-radius:50%;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;font-size:40px;color:white;box-shadow:0 6px 16px rgba(0,123,255,0.2);}
        .welcome-card h2{color:#007bff;font-size:28px;margin-bottom:10px;}
        
        /* Main Container */
        .container{max-width:800px;margin:40px auto;padding:0 20px;}
        
        /* Card Styling */
        .card{background:white;padding:40px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.1);margin-bottom:30px;}
        .card-title{color:#007bff;font-size:22px;margin-bottom:30px;text-align:center;padding-bottom:20px;border-bottom:2px solid #e9ecef;display:flex;align-items:center;justify-content:center;gap:10px;}
        
        /* Profile Info Display */
        .info-grid{display:grid;gap:20px;}
        .info-item{display:flex;align-items:flex-start;gap:20px;padding:20px;background:#f8f9fa;border-radius:12px;border-left:4px solid #007bff;transition:all 0.3s;}
        .info-item:hover{background:#e9ecef;}
        .info-icon{width:50px;height:50px;background:rgba(0,123,255,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#007bff;font-size:20px;flex-shrink:0;}
        .info-content{flex:1;}
        .info-content h4{color:#6c757d;font-size:14px;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;}
        .info-content p{color:#333;font-weight:600;font-size:16px;line-height:1.5;}
        
        /* Form Styling */
        .form-group{margin-bottom:25px;}
        .form-label{display:block;margin-bottom:10px;color:#495057;font-weight:600;font-size:15px;}
        .form-control{width:100%;padding:14px 18px;border:1px solid #ced4da;border-radius:10px;font-size:16px;transition:all 0.3s;background:#f8f9fa;}
        .form-control:focus{outline:none;border-color:#007bff;background:white;box-shadow:0 0 0 3px rgba(0,123,255,0.1);}
        .form-control:disabled{background:#e9ecef;color:#6c757d;cursor:not-allowed;}
        
        /* Alert */
        .alert{background:#d4edda;color:#155724;padding:15px;border-radius:10px;margin-bottom:25px;border-left:4px solid #28a745;text-align:center;}
        
        /* Action Buttons */
        .actions{display:flex;gap:15px;margin-top:40px;justify-content:center;}
        .actions .btn{min-width:180px;justify-content:center;}
        
        /* Footer */
        .footer{background:#f8f9fa;color:#6c757d;text-align:center;padding:20px;margin-top:50px;border-top:1px solid #dee2e6;}
        
        /* Responsive */
        @media(max-width:768px){
            .header{flex-direction:column;gap:15px;text-align:center;padding:15px;}
            .container{padding:0 15px;margin:30px auto;}
            .card{padding:25px;}
            .actions{flex-direction:column;}
            .actions .btn{width:100%;}
            .info-item{flex-direction:column;gap:15px;text-align:center;}
            .info-icon{margin:0 auto;}
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {opacity:0; transform:translateY(20px);}
            to {opacity:1; transform:translateY(0);}
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Hide/show modes */
        .mode-tampil { display: block; }
        .mode-edit { display: block; }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <h1>🏪 Toko Kita</h1>
        <a href="dashboard.php" class="btn btn-secondary">← Kembali KONTOL</a>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="welcome-card fade-in">
            <div class="avatar"><?= strtoupper(substr($pelanggan['nama'], 0, 1)) ?></div>
            <h2><?= $mode === 'edit' ? 'Edit Profil' : 'Profil Saya' ?></h2>
            <p style="color:#666;">
                <?= $mode === 'edit' ? 'Perbarui informasi pribadi Anda' : 'Selamat datang di halaman profil Anda' ?>
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container">
        <!-- Success Message -->
        <?php if(isset($pesan_sukses)): ?>
        <div class="alert fade-in">
            ✅ <?= $pesan_sukses ?>
        </div>
        <?php endif; ?>
        
        <!-- MODE TAMPIL PROFIL -->
        <?php if($mode === 'tampil'): ?>
        <section class="card fade-in">
            <h3 class="card-title"><span>📋</span> Informasi Profil</h3>
            
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">👤</div>
                    <div class="info-content">
                        <h4>Nama Lengkap</h4>
                        <p><?= htmlspecialchars($pelanggan['nama']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📧</div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p><?= htmlspecialchars($pelanggan['email']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">🏠</div>
                    <div class="info-content">
                        <h4>Alamat</h4>
                        <p><?= htmlspecialchars($pelanggan['alamat']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📱</div>
                    <div class="info-content">
                        <h4>Telepon</h4>
                        <p><?= htmlspecialchars($pelanggan['telepon']); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Edit di bawah profil -->
            <div class="actions">
                <a href="?mode=edit" class="btn btn-edit">
                    <span>✏️</span> Edit Profil
                </a>
            </div>
        </section>
        <?php endif; ?>
        
        <!-- MODE EDIT PROFIL -->
        <?php if($mode === 'edit'): ?>
        <section class="card fade-in">
            <h3 class="card-title"><span>✏️</span> Edit Profil</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" 
                           value="<?= htmlspecialchars($pelanggan['nama']); ?>" 
                           placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" 
                           value="<?= htmlspecialchars($pelanggan['email']); ?>" 
                           disabled>
                    <small style="color:#6c757d; display:block; margin-top:8px; font-size:14px;">
                        Email tidak dapat diubah
                    </small>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="alamat">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat" 
                              rows="4" placeholder="Masukkan alamat lengkap" required><?= htmlspecialchars($pelanggan['alamat']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="telepon">Nomor Telepon</label>
                    <input type="tel" class="form-control" id="telepon" name="telepon" 
                           value="<?= htmlspecialchars($pelanggan['telepon']); ?>" 
                           placeholder="Contoh: 081234567890" 
                           pattern="^[0-9+\-\s]{10,15}$" required>
                    <small style="color:#6c757d; display:block; margin-top:8px; font-size:14px;">
                        Format: 10-15 digit angka
                    </small>
                </div>
                
                <!-- Hidden input untuk trigger -->
                <input type="hidden" name="update_profil" value="1">
                
                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        <span>💾</span> Simpan Perubahan
                    </button>
                    <a href="?mode=tampil" class="btn btn-secondary">
                        <span>❌</span> Batal
                    </a>
                </div>
            </form>
        </section>
        <?php endif; ?>
        
        <!-- Additional Info -->
        <?php if($mode === 'tampil'): ?>
        <section class="card fade-in" style="animation-delay:0.2s;">
            <h3 class="card-title"><span>ℹ️</span> Informasi Tambahan</h3>
            <p style="color:#666;text-align:center;line-height:1.6;">
                Untuk menjaga keamanan akun Anda, pastikan data pribadi selalu diperbarui.<br>
                Jika ada perubahan pada email, silakan hubungi customer service kami.
            </p>
        </section>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Toko Kita. Semua hak dilindungi.</p>
    </footer>
    
    <script>
        // Animasi dan interaksi
        document.addEventListener('DOMContentLoaded', function() {
            // Animasi untuk info items
            const infoItems = document.querySelectorAll('.info-item');
            infoItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Validasi form
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const telepon = document.getElementById('telepon');
                    const teleponPattern = /^[0-9+\-\s]{10,15}$/;
                    
                    if (!teleponPattern.test(telepon.value)) {
                        e.preventDefault();
                        alert('Nomor telepon harus 10-15 digit angka!');
                        telepon.focus();
                        telepon.style.borderColor = '#dc3545';
                        telepon.style.boxShadow = '0 0 0 3px rgba(220,53,69,0.1)';
                    }
                });
                
                // Real-time validation
                const teleponInput = document.getElementById('telepon');
                if (teleponInput) {
                    teleponInput.addEventListener('input', function() {
                        const pattern = /^[0-9+\-\s]{10,15}$/;
                        if (pattern.test(this.value)) {
                            this.style.borderColor = '#28a745';
                            this.style.boxShadow = '0 0 0 3px rgba(40,167,69,0.1)';
                        } else {
                            this.style.borderColor = '#dc3545';
                            this.style.boxShadow = '0 0 0 3px rgba(220,53,69,0.1)';
                        }
                    });
                }
            }
            
            // Smooth scroll untuk alert
            const alert = document.querySelector('.alert');
            if (alert) {
                setTimeout(() => {
                    alert.style.opacity = '0.7';
                }, 3000);
                
                // Scroll ke alert jika ada
                alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Hover effects untuk tombol
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.02)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>