<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

$id = $_GET['id'] ?? null;
if(!$id){
    header("location:user.php");
    exit();
}

$user = mysqli_fetch_assoc(mysqli_query($koneksi,"select * from user where user_id='$id'"));

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username    = $_POST['username'];
    $password    = $_POST['password'];
    $user_nama   = $_POST['user_nama'];
    $user_status = $_POST['user_status'];

    if($password != ''){
        $password = md5($password);
        mysqli_query($koneksi,"update user set username='$username',password='$password',user_nama='$user_nama', user_status='$user_status'where user_id='$id'");
    } else {
        mysqli_query($koneksi,"update user set username='$username',user_nama='$user_nama',user_status='$user_status'where user_id='$id'");
    }

    header("location:user.php");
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
            <h4>Edit User</h4>
        </div>

        <div class="panel-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control"
                           value="<?php echo $user['username']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Password <small>(kosongkan jika tidak diganti)</small></label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="user_nama" class="form-control"
                           value="<?php echo $user['user_nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="user_status" class="form-control" required>
                        <option value="1" <?php if($user['user_status']==1) echo 'selected'; ?>>Admin</option>
                        <option value="2" <?php if($user['user_status']==2) echo 'selected'; ?>>Kasir</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-outline-blue">
                    <i class="glyphicon glyphicon-save"></i> Update
                </button>

                <a href="user.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
