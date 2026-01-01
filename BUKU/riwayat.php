<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['pelanggan'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pesanan</title>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 30px;
    }

    .container {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    h2 {
        margin-bottom: 15px;
        color: #2c3e50;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th {
        background: #3498db;
        color: white;
        padding: 10px;
        text-align: center;
    }

    table td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    table tr:hover {
        background: #f2f7ff;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 12px;
        color: white;
        display: inline-block;
    }

    .menunggu {
        background: #f39c12;
    }

    .verifikasi {
        background: #9b59b6;
    }

    .kirim {
        background: #27ae60;
    }

    .btn-detail {
        padding: 6px 12px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 13px;
    }

    .btn-detail:hover {
        background: #217dbb;
    }
</style>
</head>
<body>

<div class="container">
<h2>📦 Riwayat Pesanan</h2>

<table>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Metode</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "
    SELECT * FROM pesanan
    WHERE id_pelanggan='$id_pelanggan'
    ORDER BY id_pesanan DESC
");

while ($row = mysqli_fetch_assoc($data)) {

    if ($row['status_pesanan'] == "Menunggu Pembayaran") {
        $badge = "menunggu";
    } elseif ($row['status_pesanan'] == "Menunggu Verifikasi") {
        $badge = "verifikasi";
    } else {
        $badge = "kirim";
    }
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['tanggal_pesanan']; ?></td>
    <td>Rp <?= number_format($row['total_bayar'],0,',','.'); ?></td>
    <td><?= $row['metode_pembayaran']; ?></td>
    <td>
        <span class="badge <?= $badge; ?>">
            <?= $row['status_pesanan']; ?>
        </span>
    </td>
    <td>
        <a class="btn-detail" href="detail_pesanan.php?id=<?= $row['id_pesanan']; ?>">
            Detail
        </a>
    </td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
