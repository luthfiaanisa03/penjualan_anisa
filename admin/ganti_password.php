<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $pass_lama = md5($_POST['pass_lama']);
    $pass_baru = md5($_POST['pass_baru']);
    $user_id   = $_SESSION['user_id'];

    $cek = mysqli_query($koneksi,"select * from user where user_id='$user_id' and password='$pass_lama'");
    if(mysqli_num_rows($cek) > 0){
        mysqli_query($koneksi,"update user set password='$pass_baru' where user_id='$user_id'");
        echo "<script>alert('Password berhasil diubah'); window.location='ganti_password.php';</script>";
    } else {
        echo "<script>alert('Password lama salah'); window.location='ganti_password.php';</script>";
    }
}
?>

<style>
/* PANEL */
.panel{
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.panel-heading{
    color: #0284c7;
    font-weight: 600;
}

/* BUTTON OUTLINE BIRU */
.btn-outline-blue{
    background: transparent;
    color: #0284c7;
    border: 2px solid #0284c7;
    border-radius: 10px;
    font-weight: 500;
    padding: 6px 18px;
}

.btn-outline-blue:hover{
    background: #0284c7;
    color: #fff;
}
</style>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Ganti Password</h4>
        </div>

        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Password Lama</label>
                    <input type="password" name="pass_lama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="pass_baru" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-outline-blue">
                    <i class="glyphicon glyphicon-save"></i> Simpan
                </button>

                <a href="index.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
