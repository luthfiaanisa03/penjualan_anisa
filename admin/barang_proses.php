<?php
include '../koneksi.php';

$aksi = $_GET['aksi'] ?? '';
$id = $_GET['id'] ?? '';

if($aksi == 'hapus' && $id){
    mysqli_query($koneksi,"delete from barang where id_barang='$id'");
    header("location:barang.php");
}
?>
