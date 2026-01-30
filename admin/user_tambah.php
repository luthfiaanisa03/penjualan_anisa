<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username    = $_POST['username'];
    $password    = md5($_POST['password']);
    $user_nama   = $_POST['user_nama'];
    $user_status = $_POST['user_status'];

    mysqli_query($koneksi,"insert into user (username,password,user_nama,user_status) values ('$username','$password','$user_nama','$user_status')");
    header("location:user.php");
}
?>

<style>
/* PANEL */
.panel{
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.panel-heading{
    font-weight: 600;
    color: #0284c7;
}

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
</style>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Tambah User</h4>
        </div>

        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="user_nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="user_status" class="form-control" required>
                        <option value="1">Admin</option>
                        <option value="2">Kasir</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-outline-blue">
                    <i class="glyphicon glyphicon-save"></i> Simpan
                </button>

                <a href="user.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
