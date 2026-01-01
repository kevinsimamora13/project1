<?php
include "koneksi.php";
$message = "";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_produk']);
    $harga = trim($_POST['harga']);
    $deskripsi = trim($_POST['deskripsi']);
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    
    if (empty($nama) || empty($harga) || empty($deskripsi) || empty($gambar)) {
        $message = "<p style='color:red;'>Semua field wajib diisi!</p>";
    } else {
        $ekstensi = pathinfo($gambar, PATHINFO_EXTENSION);
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        
        if (!in_array(strtolower($ekstensi), $allowed)) {
            $message = "<p style='color:red;'>Tipe file tidak diperbolehkan! (hanya jpg, jpeg, png, gif)</p>";
        } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
            $message = "<p style='color:red;'>Ukuran gambar maksimal 2 MB!</p>";
        } else {
            $namafilebaru = time() . '_' . $gambar;
            move_uploaded_file($tmp, "gambar/" . $namafilebaru);
            
            $sql = "INSERT INTO produk (nama_produk, harga, deskripsi, gambar) VALUES ('$nama', '$harga', '$deskripsi', '$namafilebaru')";
            $query = mysqli_query($koneksi, $sql);
            
            if ($query) {
                $message = "<p style='color:green;'>Data produk berhasil disimpan!</p>";
            } else {
                $message = "<p style='color:red;'>Terjadi kesalahan saat menyimpan!</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Produk</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #eef2f7 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 20px 0;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
        }
        
        .container {
            width: 90%;
            max-width: 600px;
            margin: 100px auto 40px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }
        
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #007bff, #0056b3);
            border-radius: 15px 15px 0 0;
        }
        
        h2 {
            text-align: center;
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .message {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        form {
            display: grid;
            gap: 15px;
        }
        
        label {
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }
        
        input[type="text"], 
        input[type="number"], 
        textarea, 
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            background: #f8f9fa;
            outline: none;
        }
        
        input:focus, 
        textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        
        textarea {
            height: 100px;
            resize: vertical;
        }
        
        button {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.2);
        }
        
        .preview {
            text-align: center;
            margin: 15px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }
        
        .preview img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }
        
        .back {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .back a {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .back a:hover {
            background: rgba(0,123,255,0.1);
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 80px auto 20px;
                padding: 20px;
            }
            
            header {
                font-size: 20px;
                padding: 15px 0;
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
    <header>Input Produk Baru</header>
    
    <div class="container">
        <h2>Tambah Produk</h2>
        <div class="message"><?= $message; ?></div>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Produk:</label>
            <input type="text" name="nama_produk" placeholder="Masukkan nama produk" required>
            
            <label>Harga Produk:</label>
            <input type="number" name="harga" placeholder="Masukkan harga produk" required>
            
            <label>Pencipta & Terbit:</label>
            <textarea name="deskripsi" placeholder="Masukkan deskripsi produk" required></textarea>
            
            <label>Upload Gambar:</label>
            <input type="file" name="gambar" accept="image/*" onchange="previewImage(event)" required>
            
            <div class="preview">
                <img id="preview" src="#" alt="Preview Gambar">
            </div>
            
            <button type="submit" name="simpan">Simpan Produk</button>
        </form>
        
        <div class="back">
            <a href="produk_tampil.php">← Kembali ke Daftar Produk</a>
        </div>
    </div>
    
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                document.getElementById('preview').src = reader.result;
                document.getElementById('preview').style.display = "block";
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
    <a href="dashboard.php" class="home-btn">🏠</a>
</body>
</html>