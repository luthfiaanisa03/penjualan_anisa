<?php
include '../koneksi.php';
session_start();

$aksi = $_POST['aksi'] ?? $_GET['aksi'];

if($aksi == 'tambah'){
    $id_barang = $_POST['id_barang'];
    $jumlah_jual = $_POST['jumlah_jual'];
    $user_id = $_POST['user_id'];

    // ambil harga dan stok barang
    $barang = mysqli_query($koneksi,"select * from barang where id_barang='$id_barang'");
    $b = mysqli_fetch_assoc($barang);

    if($jumlah_jual > $b['stok']){
        echo "<script>alert('Stok tidak cukup!'); window.location='penjualan.php';</script>";
        exit();
    }

    $harga_barang = $b['harga_jual'];
    $total_harga = $harga_barang * $jumlah_jual;
    $tgl_jual = date('Y-m-d');

    mysqli_query($koneksi,"insert into penjualan (id_barang,user_id,jumlah_jual,harga_barang,total_harga,tgl_jual) values ('$id_barang','$user_id','$jumlah_jual','$harga_barang','$total_harga','$tgl_jual')");

    mysqli_query($koneksi,"update barang set stok=stok-$jumlah_jual where id_barang='$id_barang'");
    header("location:penjualan.php");

}elseif($aksi == 'hapus'){
    $id = $_GET['id'];
    // ambil jumlah barang sebelum hapus
    $p = mysqli_query($koneksi,"select * from penjualan where id_jual='$id'");
    $d = mysqli_fetch_assoc($p);
    mysqli_query($koneksi,"update barang set stok=stok+{$d['jumlah_jual']} where id_barang={$d['id_barang']}");
    mysqli_query($koneksi,"delete from penjualan where id_jual='$id'");
    header("location:penjualan.php");

}elseif($aksi == 'edit'){
    $id = $_GET['id'];
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $jumlah_baru = $_POST['jumlah_jual'];
        $p = mysqli_query($koneksi,"select * from penjualan where id_jual='$id'");
        $d = mysqli_fetch_assoc($p);
        $selisih = $jumlah_baru - $d['jumlah_jual'];

        // cek stok
        $stok_barang = mysqli_query($koneksi,"select stok from barang where id_barang={$d['id_barang']}");
        $s = mysqli_fetch_assoc($stok_barang);
        if($selisih > $s['stok']){
            echo "<script>alert('Stok tidak cukup!'); window.location='penjualan.php';</script>";
            exit();
        }

        $total_harga = $jumlah_baru * $d['harga_barang'];
        mysqli_query($koneksi,"update penjualan set jumlah_jual='$jumlah_baru', total_harga='$total_harga' where id_jual='$id'");
        mysqli_query($koneksi,"update barang set stok=stok-$selisih where id_barang={$d['id_barang']}");
        header("location:penjualan.php");
    }else{
        // tampilkan form edit
        $p = mysqli_query($koneksi,"select p.*, b.nama_barang from penjualan p join barang b on p.id_barang=b.id_barang where id_jual='$id'");
        $d = mysqli_fetch_assoc($p);
        echo "<div class='container'>
                <h3>Edit Penjualan</h3>
                <form method='POST' action='proses_penjualan.php?aksi=edit&id={$id}'>
                    <div class='form-group'>
                        <label>Nama Barang</label>
                        <input type='text' class='form-control' value='{$d['nama_barang']}' disabled>
                    </div>
                    <div class='form-group'>
                        <label>Jumlah</label>
                        <input type='number' name='jumlah_jual' class='form-control' value='{$d['jumlah_jual']}' min='1' required>
                    </div>
                    <button type='submit' class='btn btn-info'>Update</button>
                    <a href='penjualan.php' class='btn btn-default'>Batal</a>
                </form>
              </div>";
    }
}
?>
