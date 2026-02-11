<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

// filter
$kasir_filter  = $_POST['kasir'] ?? '';
$tanggal_awal  = $_POST['tanggal_awal'] ?? '';
$tanggal_akhir = $_POST['tanggal_akhir'] ?? '';

$where = "1";
if($kasir_filter != '') $where .= " and p.user_id='$kasir_filter'";
if($tanggal_awal != '' && $tanggal_akhir != '')
    $where .= " and p.tgl_jual between '$tanggal_awal' and '$tanggal_akhir'";
?>

<style>
body{
    font-family: 'Poppins', sans-serif;
    background: #f0f9ff;
}
.alert-page{
    background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
    border: 1px solid #bae6fd;
    color: #0369a1;
    border-radius: 14px;
    text-align: center;
    padding: 15px;
    margin-bottom: 20px;
}
.panel{
    border-radius: 14px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 12px rgba(0,0,0,.06);
}
.panel-heading{
    background: #ffffff !important;
    border-bottom: 1px solid #e5e7eb;
    border-radius: 14px 14px 0 0;
    color: #0284c7;
    font-weight: 600;
}
.filter-btn{
    background: #0284c7;
    color: #fff;
    border-radius: 10px;
}
.print-btn{
    background: #16a34a;
    color:#fff;
    border-radius:10px;
}
table th{
    background: #e0f2fe;
    color: #0369a1;
    text-align: center;
}
.grand-total{
    background: #f8fafc;
    font-weight: 600;
}
.print-icon{
    background:#16a34a;
    color:#fff;
    padding:6px 12px;
    border-radius:10px;
    font-size:13px;
    text-decoration:none;
}
.print-icon i{
    margin-right:5px;
}

</style>

<div class="container">

<div class="alert-page">
    <h4><b>Laporan Penjualan</b></h4>
</div>

<!-- FILTER -->
<div class="panel">
<div class="panel-heading"><h4>Filter Laporan</h4></div>
<div class="panel-body">
<form method="POST">
<div class="row">

<div class="col-md-4">
<label>Kasir</label>
<select name="kasir" class="form-control">
<option value="">-- Semua Kasir --</option>
<?php
$kasir = mysqli_query($koneksi,"select * from user where user_status=2");
while($k = mysqli_fetch_assoc($kasir)){
    $sel = ($kasir_filter == $k['user_id']) ? 'selected' : '';
    echo "<option value='{$k['user_id']}' $sel>{$k['user_nama']}</option>";
}
?>
</select>
</div>

<div class="col-md-3">
<label>Tanggal Awal</label>
<input type="date" name="tanggal_awal" class="form-control" value="<?= $tanggal_awal ?>">
</div>

<div class="col-md-3">
<label>Tanggal Akhir</label>
<input type="date" name="tanggal_akhir" class="form-control" value="<?= $tanggal_akhir ?>">
</div>

<div class="col-md-2" style="margin-top:25px;">
<button type="submit" class="btn filter-btn btn-block">Filter</button>
</div>

</div>
</form>
</div>
</div>

<!-- HASIL -->
<div class="panel">
<div class="panel-heading"><div class="panel-heading clearfix">
    <h4 style="float:left;">Hasil Laporan</h4>

    <?php if($tanggal_awal != '' && $tanggal_akhir != ''){ ?>
    <a href="laporan_cetak.php?awal=<?= $tanggal_awal ?>&akhir=<?= $tanggal_akhir ?>&kasir=<?= $kasir_filter ?>"
       target="_blank" class="print-icon pull-right">
        <i class="glyphicon glyphicon-print"></i> Cetak
    </a>
    <?php } ?>
</div>


</div>

<div class="panel-body">
<table class="table table-bordered table-striped">
<tr>
<th>No</th>
<th>ID Jual</th>
<th>Tanggal</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Harga</th>
<th>Total</th>
<th>Kasir</th>
</tr>

<?php
$no=1;
$grand_total=0;
$data=mysqli_query($koneksi,"select p.*, b.nama_barang, b.harga_jual, u.user_nama from penjualan p join barang b on p.id_barang=b.id_barang join user u on p.user_id=u.user_id where $where order by p.id_jual desc");

while($d=mysqli_fetch_assoc($data)){
$grand_total+=$d['total_harga'];
?>

<tr>
<td><?= $no++ ?></td>
<td>JUAL-<?= $d['id_jual'] ?></td>
<td><?= $d['tgl_jual'] ?></td>
<td><?= $d['nama_barang'] ?></td>
<td><?= $d['jumlah_jual'] ?></td>
<td>Rp <?= number_format($d['harga_jual']) ?></td>
<td>Rp <?= number_format($d['total_harga']) ?></td>
<td><?= $d['user_nama'] ?></td>
</tr>

<?php } ?>

<tr class="grand-total">
<th colspan="6" align="right">Grand Total</th>
<th colspan="2">Rp <?= number_format($grand_total) ?></th>
</tr>

</table>
</div>
</div>

</div>

<?php include 'footer.php'; ?>
