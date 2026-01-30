<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
    body{
        font-family: 'Poppins', sans-serif;
        background:#f0f9ff;
    }

    /* JUDUL */
    .title-card{
        background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
        border:1px solid #bae6fd;
        color:#0369a1;
        border-radius:14px;
        padding:15px;
        margin-bottom:20px;
        text-align:center;
    }

    /* PANEL */
    .panel{
        border-radius:14px;
        border:1px solid #e5e7eb;
        box-shadow:0 4px 12px rgba(0,0,0,0.06);
    }
    .panel-heading{
        background:#ffffff !important;
        color:#0284c7;
        font-weight:600;
        border-bottom:1px solid #e5e7eb;
        border-radius:14px 14px 0 0;
    }

    /* TABLE */
    table th{
        background:#e0f2fe;
        color:#0369a1;
        text-align:center;
    }
    table td{
        vertical-align:middle !important;
    }
</style>

<div class="container">

    <!-- JUDUL -->
    <div class="title-card">
        <h4 style="margin:0;"><b>Laporan Penjualan</b></h4>
    </div>

    <!-- PANEL -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Riwayat Penjualan Anda</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>NO</th>
                    <th>ID Jual</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Harga Jual</th>
                    <th>Total Harga</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"select penjualan.*, barang.nama_barang, barang.harga_jual from penjualan join barang on penjualan.id_barang = barang.id_barang where penjualan.user_id='{$_SESSION['user_id']}' order by tgl_jual desc");

                while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td>JUAL-<?php echo $d['id_jual']; ?></td>
                    <td><?php echo $d['tgl_jual']; ?></td>
                    <td><?php echo $d['nama_barang']; ?></td>
                    <td class="text-center"><?php echo $d['jumlah_jual']; ?></td>
                    <td><?php echo "Rp ".number_format($d['harga_jual']); ?></td>
                    <td><?php echo "Rp ".number_format($d['total_harga']); ?></td>
                </tr>
                <?php } ?>

            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
