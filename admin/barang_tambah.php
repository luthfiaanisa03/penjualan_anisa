<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama = $_POST['nama_barang'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi,"insert into barang (nama_barang,harga_beli,harga_jual,stok) values ('$nama','$harga_beli','$harga_jual','$stok')");

    header("location:barang.php");
}
?>

<style>
/* BUTTON OUTLINE SKY BLUE */
.btn-outline-blue{
    background: transparent;
    color: #0284c7;
    border: 2px solid #0284c7;
    border-radius: 10px;
    font-weight: 500;
    padding: 6px 16px;
}

.btn-outline-blue:hover{
    background: #0284c7;
    color: #fff;
}

/* PANEL */
.panel{
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.panel-heading{
    font-weight: 600;
    color: #0284c7;
}
</style>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Tambah Barang</h4>
        </div>

        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" min="0" required>
                </div>

                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" min="0" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" min="0" required>
                </div>

                <button type="submit" class="btn btn-outline-blue">
                    <i class="glyphicon glyphicon-save"></i> Simpan
                </button>

                <a href="barang.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
