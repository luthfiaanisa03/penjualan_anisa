<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['id_user']) || $_SESSION['user_status'] != 1){
    header("location: ../login.php");
    exit();
}

$id = $_GET['id'];
mysqli_query($koneksi, "delete from barang where id_barang='$id'");
echo "<script>alert('Barang berhasil dihapus'); window.location='barang.php';</script>";
