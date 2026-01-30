<?php
include 'header.php';
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background: #f0f9ff;
        }

        /* WELCOME */
        .welcome-card{
            background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
            border: 1px solid #bae6fd;
            color: #0369a1;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 25px;
            text-align: center;
        }

        /* PANEL */
        .panel{
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .panel-heading{
            font-weight: 600;
            background: #ffffff !important;
            border-bottom: 1px solid #e5e7eb;
            border-radius: 14px 14px 0 0;
            color: #0284c7;
        }

        /* STAT CARD */
        .stat-card{
            background: #ffffff;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon{
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #0284c7;
            margin-right: 15px;
        }

        .stat-info h3{
            margin: 0;
            font-weight: 600;
            color: #0f172a;
        }

        .stat-info span{
            font-size: 13px;
            color: #64748b;
        }

        /* TABLE */
        table th{
            background: #e0f2fe;
            color: #0369a1;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- WELCOME -->
    <div class="welcome-card">
        <h4 style="margin:0;">
            <b>Selamat Datang!</b> <?php echo $_SESSION['username']; ?> di Dashboard Kasir
        </h4>
    </div>

    <!-- DASHBOARD -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Dashboard</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <?php
                    $jual = mysqli_query($koneksi, "select * from penjualan where user_id='{$_SESSION['user_id']}'");
                    $today = date('Y-m-d');
                    $hari = mysqli_query($koneksi, "select * from penjualan where user_id='{$_SESSION['user_id']}' and date(tgl_jual)='$today'");
                    $barang = mysqli_query($koneksi, "select * from barang");
                ?>

                <!-- TOTAL TRANSAKSI -->
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="glyphicon glyphicon-shopping-cart"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo mysqli_num_rows($jual); ?></h3>
                            <span>Total Transaksi Anda</span>
                        </div>
                    </div>
                </div>

                <!-- PENJUALAN HARI INI -->
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="glyphicon glyphicon-calendar"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo mysqli_num_rows($hari); ?></h3>
                            <span>Penjualan Hari Ini</span>
                        </div>
                    </div>
                </div>

                <!-- JUMLAH BARANG -->
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="glyphicon glyphicon-th-large"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo mysqli_num_rows($barang); ?></h3>
                            <span>Jumlah Barang</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- RIWAYAT -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Riwayat Penjualan Anda</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">NO</th>
                    <th>ID Jual</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Harga Jual</th>
                    <th>Total Harga</th>
                </tr>

                <?php
                    $data = mysqli_query($koneksi, "select penjualan.*, barang.nama_barang, barang.harga_jual from penjualan join barang on penjualan.id_barang = barang.id_barang where penjualan.user_id='{$_SESSION['user_id']}'order by id_jual desc limit 10");

                    $no = 1;
                    while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td>JUAL-<?php echo $d['id_jual']; ?></td>
                    <td><?php echo $d['tgl_jual']; ?></td>
                    <td><?php echo $d['nama_barang']; ?></td>
                    <td><?php echo "Rp ".number_format($d['harga_jual']); ?></td>
                    <td><?php echo "Rp ".number_format($d['total_harga']); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
</body>
</html>
