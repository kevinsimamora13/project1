<?php
session_start();
include "koneksi.php";

// Cek apakah form login dikirim
if (isset($_POST['login'])) {
    // Ambil data dari form
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    
    // Validasi: cek apakah email dan password diisi
    if (empty($email) || empty($password)) {
        header("Location: login.php?pesan=Email dan password harus diisi");
        exit;
    }
    
    // Query untuk cek email di database
    $sql = "SELECT * FROM pelanggan WHERE email = '$email'";
    $result = mysqli_query($koneksi, $sql);
    
    // Cek apakah email ditemukan
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi password: bandingkan password MD5
        if (md5($password) == $user['password']) {
            // Login sukses: simpan data user ke session
            $_SESSION['pelanggan'] = $user;
            $_SESSION['id_pelanggan'] = $user['id_pelanggan'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            
            // Redirect ke index.html (halaman utama)
            header("Location: dashboard.php");
            exit;
        } else {
            // Password salah
            header("Location: login.php?pesan=Password salah");
            exit;
        }
    } else {
        // Email tidak ditemukan
        header("Location: login.php?pesan=Email tidak terdaftar");
        exit;
    }
} else {
    // Jika akses langsung ke file ini tanpa submit form
    header("Location: login.php");
    exit;
}
?>