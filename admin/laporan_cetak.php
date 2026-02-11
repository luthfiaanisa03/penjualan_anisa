<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

$tanggal_awal  = $_GET['awal'] ?? '';
$tanggal_akhir = $_GET['akhir'] ?? '';
$kasir_filter  = $_GET['kasir'] ?? '';

$where = "1";
if($kasir_filter != '') $where .= " and p.user_id='$kasir_filter'";
if($tanggal_awal != '' && $tanggal_akhir != '')
    $where .= " and p.tgl_jual between '$tanggal_awal' and '$tanggal_akhir'";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Penjualan</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#f0f9ff;
            color:#0f172a;
        }

        .report-box{
            background:#ffffff;
            padding:30px;
            border-radius:16px;
            box-shadow:0 8px 20px rgba(2,132,199,.15);
        }

        h2{
            color:#0284c7;
            font-weight:600;
            letter-spacing:1px;
            margin-bottom:5px;
        }

        .periode{
            color:#64748b;
            margin-bottom:25px;
        }

        table th{
            background:#e0f2fe !important;
            color:#0369a1;
            text-align:center;
            font-weight:500;
        }

        table td{
            vertical-align:middle !important;
        }

        .total-row{
            background:#f8fafc;
            font-weight:600;
            color:#0284c7;
        }

        @media print{
            body{
                background:white;
            }
            .report-box{
                box-shadow:none;
                border-radius:0;
            }
        }
    </style>
</head>

<body onload="window.print()">

<div class="container">
    <div class="col-md-12 report-box">

        <center>
            <h2>LAPORAN PENJUALAN</h2>
            <div class="periode">
                Periode <?= $tanggal_awal ?> s/d <?= $tanggal_akhir ?>
            </div>
        </center>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="5%">No</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total</th>
            </tr>

            <?php
            $no = 1;
            $grand_total = 0;
            $data = mysqli_query($koneksi,"select p.tgl_jual, u.user_nama, p.total_harga from penjualan p join user u on p.user_id = u.user_id where $where order by p.tgl_jual asc");

            while($d = mysqli_fetch_assoc($data)){
                $grand_total += $d['total_harga'];
            ?>
            <tr>
                <td align="center"><?= $no++; ?></td>
                <td><?= $d['tgl_jual']; ?></td>
                <td><?= $d['user_nama']; ?></td>
                <td>Rp <?= number_format($d['total_harga']); ?></td>
            </tr>
            <?php } ?>

            <tr class="total-row">
                <th colspan="3" style="text-align:right;">TOTAL</th>
                <th>Rp <?= number_format($grand_total); ?></th>
            </tr>
        </table>

        <p class="text-center" style="margin-top:30px;color:#64748b;">
            <i>"Laporan ini dicetak secara otomatis oleh sistem"</i>
        </p>

    </div>
</div>

</body>
</html>
