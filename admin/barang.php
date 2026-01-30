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
        margin-bottom: 20px;
        padding: 15px;
    }

    /* BUTTON */
    .btn-primary-soft{
        background: #0284c7;
        border: none;
        border-radius: 10px;
        color: #fff;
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

    /* ACTION BUTTON */
    .btn-icon{
        border-radius: 8px;
        padding: 4px 8px;
    }
</style>

<div class="container">

    <!-- JUDUL -->
    <div class="alert-page">
        <h4 style="margin:0;"><b>Data Barang</b></h4>
    </div>

    <!-- TAMBAH -->
    <a href="barang_tambah.php" class="btn btn-primary-soft">
        <i class="glyphicon glyphicon-plus"></i> Tambah Barang
    </a>

    <!-- TABEL -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Daftar Barang</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="5%">NO</th>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="15%">Aksi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"select * from barang order by id_barang desc");
                while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td align="center"><?= $no++; ?></td>
                    <td><?= $d['id_barang']; ?></td>
                    <td><?= $d['nama_barang']; ?></td>
                    <td>Rp <?= number_format($d['harga_beli']); ?></td>
                    <td>Rp <?= number_format($d['harga_jual']); ?></td>
                    <td align="center"><?= $d['stok']; ?></td>
                    <td align="center">
                        <a href="barang_edit.php?id=<?= $d['id_barang']; ?>" 
                           class="btn btn-info btn-xs btn-icon">
                           <i class="glyphicon glyphicon-pencil"></i>
                        </a>

                        <a href="barang_proses.php?aksi=hapus&id=<?= $d['id_barang']; ?>" 
                           class="btn btn-danger btn-xs btn-icon"
                           onclick="return confirm('Hapus barang ini?')">
                           <i class="glyphicon glyphicon-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
