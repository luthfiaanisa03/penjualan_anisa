<?php
include 'header.php';
include '../koneksi.php';

// pastikan user login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}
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

    /* BUTTON */
    .btn-sky{
        background:#0ea5e9;
        color:#fff;
        border:none;
        font-weight:500;
    }
    .btn-sky:hover{
        background:#0284c7;
        color:#fff;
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

    .btn-info{
        background:#38bdf8;
        border:none;
    }
    .btn-info:hover{
        background:#0284c7;
    }

    .btn-danger{
        background:#ef4444;
        border:none;
    }
</style>

<div class="container">

    <!-- JUDUL -->
    <div class="title-card">
        <h4 style="margin:0;"><b>Form Penjualan</b></h4>
    </div>

    <!-- TOMBOL TAMBAH -->
    <a href="penjualan_tambah.php" class="btn btn-sky" style="margin-bottom:15px;">
        <i class="glyphicon glyphicon-plus"></i> Tambah Penjualan
    </a>

    <!-- RIWAYAT PENJUALAN -->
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
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"select p.*, b.nama_barang, b.harga_jual from penjualan p join barang b on p.id_barang = b.id_barang where p.user_id='{$_SESSION['user_id']}' order by p.id_jual desc");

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
                    <td class="text-center">
                        <a href="penjualan_invoice.php?id=<?=$d['id_jual']?>" class="btn btn-success btn-xs btn-icon" title="Invoice">
                           <i class="glyphicon glyphicon-print"></i></a>
                        <a href="penjualan_edit.php?id=<?=$d['id_jual']?>" class="btn btn-info btn-xs" title="Edit">
                            <i class="glyphicon glyphicon-pencil"></i></a>
                        <a href="proses_penjualan.php?aksi=hapus&id=<?=$d['id_jual']?>" class="btn btn-danger btn-xs" title="Hapus" onclick="return confirm('Hapus transaksi ini?')">
                            <i class="glyphicon glyphicon-trash"></i></a>
                    </td>

                </tr>
                <?php } ?>

            </table>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
