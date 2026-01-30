<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

$id = $_GET['id'] ?? null;
if(!$id){
    header("location:penjualan_admin.php");
    exit();
}

// ambil data penjualan
$p = mysqli_fetch_assoc(mysqli_query($koneksi,"select * from penjualan where id_jual='$id'"));

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $jumlah_baru = $_POST['jumlah_jual'];
    $selisih = $jumlah_baru - $p['jumlah_jual'];

    // cek stok
    $stok_barang = mysqli_fetch_assoc(
        mysqli_query($koneksi,"select stok from barang where id_barang='{$p['id_barang']}'")
    );

    if($selisih > $stok_barang['stok']){
        echo "<script>alert('Stok tidak cukup!'); window.location='penjualan_admin_edit.php?id=$id';</script>";
        exit();
    }

    $total_harga = $jumlah_baru * $p['harga_barang'];

    mysqli_query($koneksi,"update penjualan set jumlah_jual='$jumlah_baru', total_harga='$total_harga' where id_jual='$id'");

    mysqli_query($koneksi,"update barang set stok=stok-$selisih where id_barang='{$p['id_barang']}'");

    header("location:penjualan_admin.php");
}

// ambil nama barang & kasir
$barang = mysqli_fetch_assoc(mysqli_query($koneksi,"select * from barang where id_barang='{$p['id_barang']}'"));
$kasir  = mysqli_fetch_assoc(mysqli_query($koneksi,"select * from user where user_id='{$p['user_id']}'"));
?>

<style>
/* BUTTON OUTLINE BIRU */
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
            <h4>Edit Penjualan (Admin)</h4>
        </div>

        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" class="form-control" value="<?php echo $barang['nama_barang']; ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Kasir</label>
                    <input type="text" class="form-control" value="<?php echo $kasir['user_nama']; ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah_jual" class="form-control"
                           value="<?php echo $p['jumlah_jual']; ?>" min="1" required>
                </div>

                <button type="submit" class="btn btn-outline-blue">
                    <i class="glyphicon glyphicon-refresh"></i> Update
                </button>

                <a href="penjualan_admin.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
