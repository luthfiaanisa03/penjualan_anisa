<!DOCTYPE html>
<html>
<head>
    <title>Invoice Penjualan</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background:#f7fbff;
        }
        .invoice-box{
            background:#ffffff;
            padding:30px;
            border-radius:14px;
            box-shadow:0 6px 18px rgba(0,0,0,0.06);
        }
        h2{
            color:#6faef5;
            font-weight:600;
            letter-spacing:1px;
        }
        .table th{
            background:#edf5ff;
            font-weight:500;
        }
        .btn-soft{
            background:#8ec5ff;
            color:white;
            border-radius:10px;
            padding:8px 16px;
        }
        .btn-soft:hover{
            background:#6faef5;
            color:white;
        }
        .footer{
            color:#777;
            margin-top:30px;
        }
    </style>
</head>

<body>
<?php
session_start();
if($_SESSION['status']!="login"){
    header("location:../index.php?pesan=belum_login");
}
include '../koneksi.php';

$id = $_GET['id'];

$jual = mysqli_query($koneksi,"select p.*, u.user_nama from penjualan p join user u on p.user_id=u.user_id where p.id_jual='$id'
    and p.user_id='{$_SESSION['user_id']}'");
$d = mysqli_fetch_array($jual);
?>

<div class="container">
    <div class="col-md-10 col-md-offset-1 invoice-box">

        <center>
            <h2>TOKO PENJUALAN</h2>
        </center>

        <a href="penjualan_invoice_cetak.php?id=<?= $id ?>"
           target="_blank"
           class="btn btn-soft pull-right">
            <i class="glyphicon glyphicon-print"></i> Cetak
        </a>

        <br><br>

        <table class="table table-borderless">
            <tr><th width="25%">No Invoice</th><th>:</th><th>INV-<?= $d['id_jual']; ?></th></tr>
            <tr><th>Tanggal</th><th>:</th><th><?= $d['tgl_jual']; ?></th></tr>
            <tr><th>Kasir</th><th>:</th><th><?= $d['user_nama']; ?></th></tr>
            <tr><th>Total</th><th>:</th><th>Rp <?= number_format($d['total_harga']); ?></th></tr>
        </table>

        <hr>

        <h4 class="text-center" style="color:#6faef5;">Daftar Barang</h4>

        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>

            <?php
            $no=1;
            $barang=mysqli_query($koneksi,"select b.nama_barang,p.jumlah_jual,b.harga_jual,p.total_harga from penjualan p join barang b on p.id_barang=b.id_barang where p.id_jual='$id'and p.user_id='{$_SESSION['user_id']}'");
            while($b=mysqli_fetch_array($barang)){
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $b['nama_barang']; ?></td>
                <td><?= $b['jumlah_jual']; ?></td>
                <td>Rp <?= number_format($b['harga_jual']); ?></td>
                <td>Rp <?= number_format($b['total_harga']); ?></td>
            </tr>
            <?php } ?>
        </table>

        <p class="text-center footer"><i>"Terima Kasih Atas Kepercayaan Anda"</i> 💙</p>
    </div>
</div>
</body>
</html>
