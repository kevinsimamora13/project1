<?php 
include "koneksi.php"; 
$id = $_GET['id']; 
$q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'"); $data = mysqli_fetch_array($q); 
unlink("gambar_produk/" . $data['gambar']); 
mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk='$id'"); header("Location: produk_tampil.php"); 
?> 
