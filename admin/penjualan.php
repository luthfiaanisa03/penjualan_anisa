<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}
?>

<style>
    body{
        font-family: 'Poppins', sans-serif;
        background: #f0f9ff;
    }

    /* ALERT */
    .alert-page{
        background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
        border: 1px solid #bae6fd;
        color: #0369a1;
        border-radius: 14px;
        text-align: center;
        padding: 15px;
        margin-bottom: 20px;
    }

    /* BUTTON */
    .btn-primary-soft{
        background: #0284c7;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 8px 14px;
        margin-bottom: 15px;
    }

    /* PANEL */
    .panel{
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .panel-heading{
        background: #ffffff !important;
        border-bottom: 1px solid #e5e7eb;
        border-radius: 14px 14px 0 0;
        color: #0284c7;
        font-weight: 600;
    }

    /* TABLE */
    table th{
        background: #e0f2fe;
        color: #0369a1;
        text-align: center;
    }

    table td{
        vertical-align: middle !important;
    }

    /* ACTION */
    .btn-icon{
        border-radius: 8px;
        padding: 4px 8px;
    }
</style>

<div class="container">

    <!-- JUDUL -->
    <div class="alert-page">
        <h4 style="margin:0;"><b>Data Penjualan</b></h4>
    </div>

    <!-- TAMBAH -->
    <a href="penjualan_admin_tambah.php" class="btn btn-primary-soft">
        <i class="glyphicon glyphicon-plus"></i> Tambah Penjualan
    </a>

    <!-- TABEL -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Riwayat Penjualan</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="5%">NO</th>
                    <th>No Invoice</th>
                    <th>ID Jual</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Harga Jual</th>
                    <th>Total Harga</th>
                    <th>Kasir</th>
                    <th width="12%">Aksi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"select p.*, b.nama_barang, b.harga_jual, u.user_nama from penjualan p join barang b on p.id_barang = b.id_barang join user u on p.user_id = u.user_id order by p.id_jual desc");

                while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td align="center"><?= $no++; ?></td>
                    <td>JUAL-<?= $d['id_jual']; ?></td>
                    <td><?= $d['id_jual']; ?></td>
                    <td><?= $d['tgl_jual']; ?></td>
                    <td><?= $d['nama_barang']; ?></td>
                    <td align="center"><?= $d['jumlah_jual']; ?></td>
                    <td>Rp <?= number_format($d['harga_jual']); ?></td>
                    <td>Rp <?= number_format($d['total_harga']); ?></td>
                    <td><?= $d['user_nama']; ?></td>
                    <td align="center">
                        <a href="penjualan_invoice.php?id=<?= $d['id_jual']; ?>" class="btn btn-success btn-xs btn-icon" title="Invoice">
                           <i class="glyphicon glyphicon-print"></i></a>
                        <a href="penjualan_edit.php?id=<?= $d['id_jual']; ?>" class="btn btn-info btn-xs btn-icon" title="Edit">
                           <i class="glyphicon glyphicon-pencil"></i></a>
                        <a href="penjualan_hapus.php?aksi=hapus&id=<?= $d['id_jual']; ?>"  class="btn btn-danger btn-xs btn-icon" onclick="return confirm('Hapus transaksi ini?')" title="Hapus">
                           <i class="glyphicon glyphicon-trash"></i></a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
