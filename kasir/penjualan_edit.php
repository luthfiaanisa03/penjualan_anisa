<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

$id = $_GET['id'] ?? null;
if(!$id){
    header("location:penjualan.php");
    exit();
}

// ambil data penjualan
$p = mysqli_query($koneksi,"select p.*, b.nama_barang from penjualan p join barang b on p.id_barang = b.id_barang where p.id_jual='$id'");
$d = mysqli_fetch_assoc($p);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $jumlah_baru = $_POST['jumlah_jual'];

    $selisih = $jumlah_baru - $d['jumlah_jual'];

    // cek stok
    $stok_barang = mysqli_query($koneksi,"select stok from barang where id_barang={$d['id_barang']}");
    $s = mysqli_fetch_assoc($stok_barang);
    if($selisih > $s['stok']){
        echo "<script>alert('Stok tidak cukup!'); window.location='penjualan_edit.php?id=$id';</script>";
        exit();
    }

    $total_harga = $jumlah_baru * $d['harga_barang'];

    mysqli_query($koneksi,"update penjualan set jumlah_jual='$jumlah_baru', total_harga='$total_harga' where id_jual='$id'");
    mysqli_query($koneksi,"update barang set stok=stok-$selisih where id_barang={$d['id_barang']}");

    header("location:penjualan.php");
}
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading"><h4>Edit Penjualan</h4></div>
        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" class="form-control" value="<?php echo $d['nama_barang']; ?>" disabled>
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah_jual" class="form-control" value="<?php echo $d['jumlah_jual']; ?>" min="1" required>
                </div>
                <button type="submit" class="btn btn-info">Update</button>
                <a href="penjualan.php" class="btn btn-default">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
