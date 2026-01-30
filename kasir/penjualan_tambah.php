<?php
include 'header.php';
include '../koneksi.php';

// pastikan user login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

// proses tambah
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id_barang = $_POST['id_barang'];
    $jumlah_jual = $_POST['jumlah_jual'];
    $user_id = $_SESSION['user_id'];

    // ambil harga & stok barang
    $barang = mysqli_query($koneksi,"select * from barang where id_barang='$id_barang'");
    $b = mysqli_fetch_assoc($barang);

    if($jumlah_jual > $b['stok']){
        echo "<script>alert('Stok tidak cukup!'); window.location='penjualan_tambah.php';</script>";
        exit();
    }

    $harga_barang = $b['harga_jual'];
    $total_harga = $harga_barang * $jumlah_jual;
    $tgl_jual = date('Y-m-d');

    mysqli_query($koneksi,"insert into penjualan (id_barang,user_id,jumlah_jual,harga_barang,total_harga,tgl_jual) 
                           values ('$id_barang','$user_id','$jumlah_jual','$harga_barang','$total_harga','$tgl_jual')");

    mysqli_query($koneksi,"update barang set stok=stok-$jumlah_jual where id_barang='$id_barang'");
    header("location:penjualan.php");
}
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading"><h4>Tambah Penjualan</h4></div>
        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <select name="id_barang" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $barang = mysqli_query($koneksi,"select * from barang");
                        while($b = mysqli_fetch_assoc($barang)){
                            echo "<option value='{$b['id_barang']}'>{$b['nama_barang']} (Stok: {$b['stok']})</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah_jual" class="form-control" min="1" required>
                </div>
                <button type="submit" class="btn btn-warning"><i class="glyphicon glyphicon-save"></i> Simpan</button>
                <a href="penjualan.php" class="btn btn-default">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
