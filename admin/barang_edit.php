<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

$id = $_GET['id'] ?? null;
if(!$id){
    header("location:barang.php");
    exit();
}

// ambil data barang
$b = mysqli_fetch_assoc(mysqli_query($koneksi,"select * from barang where id_barang='$id'"));

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama = $_POST['nama_barang'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi,"update barang set nama_barang='$nama',harga_beli='$harga_beli',harga_jual='$harga_jual',stok='$stok'where id_barang='$id'");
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
            <h4>Edit Barang</h4>
        </div>

        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control"
                           value="<?php echo $b['nama_barang']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control"
                           value="<?php echo $b['harga_beli']; ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control"
                           value="<?php echo $b['harga_jual']; ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control"
                           value="<?php echo $b['stok']; ?>" min="0" required>
                </div>

                <button type="submit" class="btn btn-outline-blue">
                    <i class="glyphicon glyphicon-refresh"></i> Update
                </button>

                <a href="barang.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
