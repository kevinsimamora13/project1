<?php 
include "koneksi.php"; 
 
// Ambil semua data produk dari database 
$query = "SELECT * FROM produk ORDER BY id_produk DESC"; 
$result = mysqli_query($koneksi, $query); 
?> 
 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Daftar Produk</title> 
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #eef2f7 100%);
            margin: 0;
            padding: 0;
        }
        
        header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 20px 0;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,123,255,0.1);
        }
        
        .container {
            width: 95%;
            max-width: 1200px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .add-product {
            display: inline-block;
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .add-product:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.2);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        th {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: 600;
        }
        
        td {
            border: 1px solid #e0e0e0;
            padding: 12px;
            text-align: center;
            vertical-align: middle;
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        tr:hover {
            background: #e9ecef;
        }
        
        img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .btn-edit {
            display: inline-block;
            background: #17a2b8;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-hapus {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-edit:hover, .btn-hapus:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        
        .no-data {
            text-align: center;
            padding: 30px;
            color: #666;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 20px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            th, td {
                padding: 8px;
            }
        }
        /* Tombol Home Melayang */
        .home-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
            z-index: 1000;
        }
        
        .home-btn:hover {
            background: #0056b3;
            transform: scale(1.1);
        }
    </style>
</head> 
 
<body> 
    <header>Daftar Produk</header> 
    
    <div class="container"> 
        <a href="produk_input.php" class="add-product">+ Tambah Produk</a> 
        <h2>Data Produk Tersimpan</h2> 
        
        <table> 
            <tr> 
                <th>No</th> 
                <th>Gambar</th> 
                <th>Nama Produk</th> 
                <th>Harga</th> 
                <th>Deskripsi</th> 
                <th>Tanggal Input</th> 
                <th>Aksi</th> 
            </tr>  
            
            <?php 
            if (!$result) {
                die("Query error: " . mysqli_error($koneksi));
            }
            
            if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td><img src='gambar/" . $row['gambar'] . "' alt='Product Image'></td>";
                    echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
                    echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                    echo "<td>" . htmlspecialchars(substr($row['deskripsi'], 0, 50)) . "...</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['tanggal_input'])) . "</td>";
                    echo "<td>
                            <a href='produk_edit.php?id=" . $row['id_produk'] . "' class='btn-edit'>Edit</a>
                            <a href='produk_hapus.php?id=" . $row['id_produk'] . "' class='btn-hapus' onclick=\"return confirm('Yakin ingin menghapus produk ini?')\">Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='no-data'>Belum ada data produk.</td></tr>";
            }
            ?> 
        </table> 
    </div>
    <a href="dashboard.php" class="home-btn">🏠</a>
</body> 
</html>