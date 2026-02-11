<?php
include '../koneksi.php';

$aksi = $_GET['aksi'] ?? '';
$id = $_GET['id'] ?? '';

if($aksi == 'hapus' && $id){
    // ambil data penjualan
    $p = mysqli_fetch_assoc(mysqli_query($koneksi,"select * from penjualan where id_jual='$id'"));

    // kembalikan stok
    mysqli_query($koneksi,"update barang set stok=stok+{$p['jumlah_jual']} where id_barang={$p['id_barang']}");

    // hapus penjualan
    mysqli_query($koneksi,"delete from penjualan where id_jual='$id'");
    header("location:penjualan.php");
}
?>
