<?php
session_start();

// HAPUS SEMUA SESSION SEBELUM LOGIN
session_unset();
session_destroy();
session_start(); // Mulai session baru yang kosong

// Cek apakah ada session yang masih aktif
if (isset($_SESSION['pelanggan'])) {
    // Jika masih ada session, hapus dan redirect ke halaman login lagi
    session_unset();
    session_destroy();
    header("Location: login.php?pesan=Session+telah+dihapus");
    exit;
}

// Hapus juga session cookie jika ada
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Hapus cache browser
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Toko Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 400px;
            backdrop-filter: blur(10px);
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        input {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        input:focus {
            border-color: #4361ee;
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }
        
        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }
        
        .error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }
        
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        
        .link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .link a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .link a:hover {
            color: #3a0ca3;
            text-decoration: underline;
        }
        
        .autocomplete-off {
            /* Mencegah autofill browser */
            background-color: #fff !important;
            background-image: none !important;
            color: #000 !important;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🔐 Login Toko Buku</h2>
        
        <?php if(isset($_GET['pesan'])): ?>
            <div class="message error"><?php echo htmlspecialchars($_GET['pesan']); ?></div>
        <?php endif; ?>
        
        <?php if(isset($_GET['sukses'])): ?>
            <div class="message success"><?php echo htmlspecialchars($_GET['sukses']); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="proses_login.php" autocomplete="off">
            <div class="form-group">
                <input type="email" 
                       name="email" 
                       placeholder="Email" 
                       required 
                       autocomplete="off"
                       class="autocomplete-off">
            </div>
            
            <div class="form-group">
                <input type="password" 
                       name="password" 
                       placeholder="Password" 
                       required 
                       autocomplete="new-password"
                       class="autocomplete-off">
            </div>
            
            <button type="submit" name="login">LOGIN</button>
        </form>
        
        <div class="link">
            <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
            <p style="margin-top: 10px; font-size: 14px; color: #666;">
                <a href="login.php?force=true" style="font-size: 12px;">Reset Form Login</a>
            </p>
        </div>
    </div>
    
    <script>
        // Force clear form on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Clear form inputs
            const form = document.querySelector('form');
            if(form) {
                form.reset();
            }
            
            // Clear localStorage and sessionStorage untuk form data
            localStorage.removeItem('email');
            sessionStorage.removeItem('email');
            
            // Hapus autocomplete browser
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.value = '';
                input.autocomplete = 'off';
                
                // Force browser to not remember
                setTimeout(() => {
                    input.value = '';
                }, 100);
            });
        });
        
        // Jika ada parameter force=true di URL, clear semua
        if(window.location.href.includes('force=true')) {
            localStorage.clear();
            sessionStorage.clear();
            
            // Redirect tanpa parameter
            setTimeout(() => {
                window.location.href = window.location.href.split('?')[0];
            }, 100);
        }
    </script>
</body>
</html>