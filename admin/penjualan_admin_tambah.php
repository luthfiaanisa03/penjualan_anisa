<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id_barang = $_POST['id_barang'];
    $jumlah_jual = $_POST['jumlah_jual'];
    $user_id = $_POST['user_id'];

    // ambil data barang
    $barang = mysqli_query($koneksi,"select * from barang where id_barang='$id_barang'");
    $b = mysqli_fetch_assoc($barang);

    if($jumlah_jual > $b['stok']){
        echo "<script>alert('Stok tidak cukup!'); window.location='penjualan_admin_tambah.php';</script>";
        exit();
    }

    $harga_barang = $b['harga_jual'];
    $total_harga = $harga_barang * $jumlah_jual;
    $tgl_jual = date('Y-m-d');

    mysqli_query($koneksi,"insert into penjualan (id_barang,user_id,jumlah_jual,harga_barang,total_harga,tgl_jual) 
                           values ('$id_barang','$user_id','$jumlah_jual','$harga_barang','$total_harga','$tgl_jual')");

    mysqli_query($koneksi,"update barang set stok=stok-$jumlah_jual where id_barang='$id_barang'");
    header("location:penjualan_admin.php");
}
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
            <h4>Tambah Penjualan (Admin)</h4>
        </div>

        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <select name="id_barang" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $barang = mysqli_query($koneksi,"SELECT * FROM barang");
                        while($b = mysqli_fetch_assoc($barang)){
                            echo "<option value='{$b['id_barang']}'>
                                    {$b['nama_barang']} (Stok: {$b['stok']})
                                  </option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kasir</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">-- Pilih Kasir --</option>
                        <?php
                        $kasir = mysqli_query($koneksi,"SELECT * FROM user WHERE user_status=2");
                        while($k = mysqli_fetch_assoc($kasir)){
                            echo "<option value='{$k['user_id']}'>{$k['user_nama']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah_jual" class="form-control" min="1" required>
                </div>

                <button type="submit" class="btn btn-outline-blue">
                    <i class="glyphicon glyphicon-save"></i> Simpan
                </button>

                <a href="penjualan_admin.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
