<?php
session_start();
if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php?pesan=Silakan login dulu");
    exit;
}
$nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Buku</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --biru: #4361ee;
            --biru-gelap: #3a0ca3;
            --pink: #f72585;
            --putih: #fff;
            --abu: #f8f9fa;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: var(--abu); color: #333; }
        
        /* NAVBAR */
        .navbar {
            background: var(--putih);
            padding: 15px 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            color: var(--biru-gelap);
            font-weight: 700;
        }
        .logo i { color: var(--pink); }
        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--biru), var(--pink));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        .btn-logout {
            background: var(--biru);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-logout:hover {
            background: var(--biru-gelap);
            transform: scale(1.05);
        }
        
        /* CONTENT */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        /* WELCOME */
        .welcome {
            background: linear-gradient(135deg, var(--biru), var(--biru-gelap));
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        .welcome h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        /* MENU GRID */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .menu-card {
            background: var(--putih);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .menu-card i {
            font-size: 40px;
            color: var(--biru);
            margin-bottom: 15px;
        }
        .menu-card h3 {
            margin-bottom: 10px;
            color: var(--biru-gelap);
        }
        
        /* BOOKS */
        .books-title {
            font-size: 1.5rem;
            margin: 40px 0 20px;
            color: var(--biru-gelap);
        }
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .book-card {
            background: var(--putih);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .book-card:hover {
            transform: translateY(-5px);
        }
        .book-img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }
        .book-content {
            padding: 20px;
        }
        .book-title {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        .book-author {
            color: var(--biru);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .book-price {
            font-weight: 700;
            color: var(--biru-gelap);
            margin: 10px 0;
        }
        .btn-buy {
            width: 100%;
            background: var(--biru);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-buy:hover {
            background: var(--biru-gelap);
        }
        
        /* FOOTER */
        footer {
            background: #2b2d42;
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        .footer-section h3 {
            color: var(--pink);
            margin-bottom: 15px;
        }
        .footer-links {
            list-style: none;
        }
        .footer-links li {
            margin-bottom: 8px;
            background-color: #1d2eebff;
            padding: 10px;
            max-width: 75px;
            max-height: 155px;
            
        }
        .footer-links a {
            color: #f1f1f1ff;
            text-decoration: none;
        }
        .footer-links a:hover {
            color: white;
        }
        .copyright {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #aaa;
            font-size: 0.9rem;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 15px; padding: 15px; }
            .menu-grid { grid-template-columns: 1fr; }
            .books-grid { grid-template-columns: 1fr; }
            .welcome h1 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-book"></i>
            <span>Toko Buku Online</span>
        </div>
        <div class="user-menu">
            <div class="user-info">
                <div class="avatar"><?php echo strtoupper(substr($nama, 0, 1)); ?></div>
                <span>Halo, <?php echo htmlspecialchars($nama); ?></span>
            </div>
            <<a href="index.html" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>
    
    <!-- MAIN CONTENT -->
    <div class="container">
        <!-- WELCOME -->
        <div class="welcome">
            <h1>Selamat Datang di Toko Buku!</h1>
            <p>Temukan buku favoritmu dengan harga terbaik</p>
        </div>
        
        <!-- MENU -->
        <div class="menu-grid">
            <a href="produk_input.php" class="menu-card">
                <i class="fas fa-book"></i>
                <h3>Jual Buku</h3>
                <p>Jual buku anda</p>
            </a>
            <a href="keranjang.php" class="menu-card">
                <i class="fas fa-shopping-cart"></i>
                <h3>Keranjang</h3>
                <p>Lihat keranjang belanja</p>
            </a>
            <a href="profil.php" class="menu-card">
                <i class="fas fa-user"></i>
                <h3>Profil</h3>
                <p>Kelola akun Anda</p>
            </a>
            <a href="riwayat.php" class="menu-card">
                <i class="fas fa-history"></i>
                <h3>Riwayat</h3>
                <p>Lihat riwayat belanja</p>
            </a>
        </div>
        
        <!-- BOOKS -->
        <h2 class="books-title"><i class="fas fa-fire"></i> Buku Terpopuler</h2>
        <div class="books-grid">
            <div class="book-card">
                <img src="gambar/buku1.png" 
                     alt="Atomic Habits" class="book-img">
                <div class="book-content">
                    <h3 class="book-title">Atomic Habits</h3>
                    <p class="book-author">James Clear</p>
                    <p>Buku tentang kebiasaan baik</p>
                    <div class="book-price">Rp 89.000</div>
                    <button class="btn-buy"><i class="fas fa-cart-plus"></i> Beli</button>
                </div>
            </div>
            
            <div class="book-card">
                <img src="gambar/buku2.png" 
                     alt="Deep Work" class="book-img">
                <div class="book-content">
                    <h3 class="book-title">Deep Work</h3>
                    <p class="book-author">Cal Newport</p>
                    <p>Seni berkonsentrasi tanpa gangguan</p>
                    <div class="book-price">Rp 95.000</div>
                    <button class="btn-buy"><i class="fas fa-cart-plus"></i> Beli</button>
                </div>
            </div>
            
            <div class="book-card">
                <img src="gambar/buku3.png" 
                     alt="Psychology of Money" class="book-img">
                <div class="book-content">
                    <h3 class="book-title">Psychology of Money</h3>
                    <p class="book-author">Morgan Housel</p>
                    <p>Pelajaran tentang uang dan kebahagiaan</p>
                    <div class="book-price">Rp 102.000</div>
                    <button class="btn-buy"><i class="fas fa-cart-plus"></i> Beli</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Toko Buku Online</h3>
                <p>Platform belanja buku terpercaya</p>
            </div>
           <div class="footer-section">
    <h3>Bantuan</h3>
    <ul class="footer-links">
        <li><a href="kontak.php">Kontak</a></li>
    </ul>
</div>
        </div>
        <div class="copyright">
            <p>&copy; 2023 Toko Buku Online. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>