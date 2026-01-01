<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM produk WHERE id_produk = '$id'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<div style='text-align:center; padding:50px;'>Produk tidak ditemukan.</div>"; 
        exit;
    }
} else {
    echo "<div style='text-align:center; padding:50px;'>ID produk tidak tersedia.</div>"; 
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #eef2f7 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .produk-detail {
            display: flex;
            flex-wrap: wrap;
            padding: 30px;
            gap: 30px;
        }
        
        .produk-detail img {
            width: 100%;
            max-width: 400px;
            height: 400px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .info {
            flex: 1;
            min-width: 300px;
        }
        
        .info h2 {
            margin: 0 0 15px 0;
            color: #333;
            font-size: 28px;
        }
        
        .harga {
            color: #e91e63;
            font-size: 24px;
            font-weight: bold;
            margin: 15px 0;
            padding: 10px 0;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .tanggal {
            color: #666;
            font-size: 14px;
            margin: 15px 0;
            padding: 8px 12px;
            background: #f8f9fa;
            border-radius: 6px;
            display: inline-block;
        }
        
        .deskripsi {
            margin: 25px 0;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
            line-height: 1.8;
        }
        
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 15px 10px 15px 0;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.2);
        }
        
        .back {
            text-align: center;
            margin: 30px 0;
        }
        
        .back a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .back a:hover {
            background: rgba(0,123,255,0.1);
            padding: 10px 25px;
        }
        
        @media (max-width: 768px) {
            .produk-detail {
                flex-direction: column;
                padding: 20px;
            }
            
            .produk-detail img {
                max-width: 100%;
                height: 300px;
            }
            
            .container {
                margin: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="produk-detail">
            <img src="gambar/<?= $row['gambar']; ?>" alt="<?= $row['nama_produk']; ?>">
            <div class="info">
                <h2><?= $row['nama_produk']; ?></h2>
                <div class="harga">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
                <div class="tanggal">📅 Tanggal input: <?= date('d-m-Y H:i', strtotime($row['tanggal_input'])); ?></div>
                <div class="deskripsi"><?= nl2br($row['deskripsi']); ?></div>
                <a href="cart_tambah.php?id=<?= $row['id_produk']; ?>" class="btn">🛒 Beli Sekarang</a>
            </div>
        </div>
    </div>
    
    <div class="back">
        <a href="katalog.php">← Kembali ke Katalog</a>
    </div>
</body>
</html>