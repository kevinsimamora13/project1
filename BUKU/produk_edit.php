<?php
include "koneksi.php";
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambarLama = $data['gambar'];
    
    if ($_FILES['gambar']['name'] != "") {
        $namaFileBaru = time() . "_" . $_FILES['gambar']['name'];
        $target = "gambar/" . $namaFileBaru;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        $gambar = $namaFileBaru;
        
        if (file_exists("gambar/" . $gambarLama)) {
            unlink("gambar/" . $gambarLama);
        }
    } else {
        $gambar = $gambarLama;
    }
    
    $update = mysqli_query($koneksi, "UPDATE produk SET 
        nama_produk='$nama_produk',
        harga='$harga',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id_produk='$id'");
    
    if ($update) {
        echo "<script>alert('Data produk berhasil diperbarui!'); window.location='produk_tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:flex;justify-content:center;align-items:center;padding:20px;}
        .container{width:100%;max-width:900px;background:white;border-radius:15px;box-shadow:0 15px 40px rgba(0,0,0,0.25);overflow:hidden;}
        .form-header{background:linear-gradient(135deg,#007bff 0%,#0056b3 100%);color:white;padding:25px;text-align:center;}
        .form-header h2{font-size:28px;margin-bottom:10px;}
        .form-content{padding:30px;}
        .form-row{display:flex;gap:20px;margin-bottom:20px;}
        .form-col{flex:1;}
        label{display:block;font-weight:600;color:#444;margin-bottom:8px;}
        input,textarea{width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;font-size:14px;transition:all 0.3s;}
        input:focus,textarea:focus{border-color:#007bff;box-shadow:0 0 0 3px rgba(0,123,255,0.1);outline:none;}
        textarea{height:100px;resize:vertical;}
        .image-section{text-align:center;padding:20px;border:2px dashed #007bff;border-radius:10px;margin-bottom:20px;}
        .current-image{width:150px;height:150px;object-fit:cover;border-radius:10px;margin:10px 0;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        .file-upload{display:block;padding:15px;background:#f8f9fa;border-radius:8px;text-align:center;cursor:pointer;transition:all 0.3s;}
        .file-upload:hover{background:#e9ecef;}
        .btn-group{display:flex;gap:15px;margin-top:25px;}
        .btn{flex:1;padding:15px;border:none;border-radius:8px;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s;}
        .btn-update{background:linear-gradient(135deg,#28a745 0%,#218838 100%);color:white;}
        .btn-cancel{background:linear-gradient(135deg,#6c757d 0%,#495057 100%);color:white;text-decoration:none;text-align:center;}
        .btn:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(0,0,0,0.2);}
        @media (max-width:768px){.form-row{flex-direction:column;}.container{max-width:95%;}}
    </style>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2>✏️ Edit Produk</h2>
            <p>Perbarui informasi produk Anda</p>
        </div>
        
        <div class="form-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="image-section">
                    <img src="gambar/<?= $data['gambar']; ?>" alt="Gambar Produk" class="current-image">
                    <label for="gambar" class="file-upload">
                        📁 Klik untuk mengganti gambar
                        <input type="file" name="gambar" id="gambar" accept="image/*" style="display:none;" onchange="showFileName()">
                    </label>
                    <div id="fileInfo" style="margin-top:10px;font-size:13px;color:#666;"></div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" value="<?= $data['nama_produk']; ?>" required>
                    </div>
                    <div class="form-col">
                        <label>Harga</label>
                        <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" required><?= $data['deskripsi']; ?></textarea>
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" name="update" class="btn btn-update">💾 Update Produk</button>
                    <a href="produk_tampil.php" class="btn btn-cancel">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function showFileName() {
            var fileInput = document.getElementById('gambar');
            var fileInfo = document.getElementById('fileInfo');
            if(fileInput.files[0]) {
                var fileName = fileInput.files[0].name;
                var fileSize = (fileInput.files[0].size / 1024 / 1024).toFixed(2);
                fileInfo.innerHTML = 'File: ' + fileName + ' (' + fileSize + ' MB)';
                fileInfo.style.color = '#28a745';
            }
        }
    </script>
</body>
</html>