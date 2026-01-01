<?php
session_start();
if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Toko Kita</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        
        .header {
            background: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        
        .back-btn {
            color: white;
            text-decoration: none;
            font-weight: bold;
            float: left;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #007bff;
            margin-bottom: 20px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        
        .contact-info {
            margin: 20px 0;
        }
        
        .contact-item {
            padding: 15px;
            background: #f8f9fa;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        
        .contact-item strong {
            color: #333;
        }
        
        .contact-link {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 5px;
        }
        
        .contact-link:hover {
            background: #218838;
        }
        
        .whatsapp-link {
            background: #25D366;
        }
        
        .whatsapp-link:hover {
            background: #1DA851;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="dashboard.php" class="back-btn">&larr; Kembali</a>
        <h1>Admin</h1>
    </div>
    
    <div class="container">
        <h2>Informasi Kontak</h2>
        
        <div class="contact-info">
            <div class="contact-item">
                <strong>Nama Admin:</strong> Kevin<br>
                <strong>Jabatan:</strong> Anggota<br><br>
                <strong>Nama Admin:</strong> Giani<br>
                <strong>Jabatan:</strong> Sekretaris <br><br>
                <strong>Nama Admin:</strong> Edo<br>
                <strong>Jabatan:</strong> Admin Judol<br><br>
            </div>
            
            <div class="contact-item">
                <a href="https://wa.me/6281360625714" 
                   target="_blank" 
                   class="contact-link whatsapp-link">
                    Chat via WhatsApp
                </a>
                <strong>WhatsApp:</strong> 0813-9661-6154<br>
                <a href="https://wa.me/6281396616154" 
                   target="_blank" 
                   class="contact-link whatsapp-link">
                    Chat via WhatsApp
                </a><strong>WhatsApp:</strong> 0813-9661-6154<br>
                <a href="https://wa.me/+6285834174083" 
                   target="_blank" 
                   class="contact-link whatsapp-link">
                    Chat via WhatsApp
                </a><strong>WhatsApp:</strong> +62 858-3417-4083<br>

            </div>
            
            <div class="contact-item">
                <a href="tel:+6281360625714" class="contact-link">
                    Telepon Sekarang
                </a>
                <strong>Telepon:</strong> 0813-6062-5714<br>
                <a href="tel:+6281396616154" class="contact-link">
                    Telepon Sekarang
                </a>
                <strong>Telepon:</strong> 0813-9661-6154<br>
            </div>
            
            <div class="contact-item">
                <strong>Email:</strong> kevinsimamora00@gmail.com<br>
                <a href="mailto:kevinsimamora00@gmail.com" class="contact-link">
                    Kirim Email
                </a>
            </div>  
            
            <div class="contact-item">
                <strong>Jam Operasional:</strong><br>
                Senin - Minggu: 00:10 - 23:50 WIB
            </div>
        </div>
        
        <h2>Lokasi Toko</h2>
        <div class="contact-item">
            <strong>Alamat:</strong><br>
            Jl. Neraka Dekat Surga No. 1<br>
            Kota Medan, Sumatera utara<br>
            Kode Pos: 20147
        </div>  
    </div>
</body>
</html>