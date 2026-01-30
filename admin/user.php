<?php
include 'header.php';
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit();
}

// proses hapus
if(isset($_GET['aksi']) && $_GET['aksi']=='hapus'){
    $id = $_GET['id'];
    mysqli_query($koneksi,"delete from user where user_id='$id'");
    header("location:user.php");
}
?>

<style>
    body{
        font-family: 'Poppins', sans-serif;
        background: #f0f9ff;
    }

    /* TITLE */
    .alert-page{
        background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
        border: 1px solid #bae6fd;
        color: #0369a1;
        border-radius: 14px;
        text-align: center;
        padding: 15px;
        margin-bottom: 20px;
    }

    /* PANEL */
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

    /* BUTTON */
    .btn-add{
        background: #0284c7;
        color: #fff;
        border-radius: 10px;
        border: none;
        margin-bottom: 12px;
    }

    .btn-add:hover{
        background: #0369a1;
        color: #fff;
    }

    /* TABLE */
    table th{
        background: #e0f2fe;
        color: #0369a1;
        text-align: center;
    }

    table td{
        vertical-align: middle !important;
    }

    /* AKSI */
    .btn-edit{
        background: #38bdf8;
        color: #fff;
        border-radius: 8px;
    }

    .btn-delete{
        background: #ef4444;
        color: #fff;
        border-radius: 8px;
    }

    .badge-admin{
        background: #0284c7;
    }

    .badge-kasir{
        background: #16a34a;
    }
</style>

<div class="container">

    <!-- JUDUL -->
    <div class="alert-page">
        <h4 style="margin:0;"><b>Data User</b></h4>
    </div>

    <!-- PANEL -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Daftar User</h4>
        </div>
        <div class="panel-body">

            <a href="user_tambah.php" class="btn btn-add">
                <i class="glyphicon glyphicon-plus"></i> Tambah User
            </a>

            <table class="table table-bordered table-striped">
                <tr>
                    <th width="5%">No</th>
                    <th>Username</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th width="15%">Aksi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"select * from user order by user_id desc");
                while($d = mysqli_fetch_assoc($data)){
                    $status = ($d['user_status']==1)
                        ? "<span class='badge badge-admin'>Admin</span>"
                        : "<span class='badge badge-kasir'>Kasir</span>";

                    echo "<tr>
                            <td align='center'>".$no++."</td>
                            <td>{$d['username']}</td>
                            <td>{$d['user_nama']}</td>
                            <td align='center'>{$status}</td>
                            <td align='center'>
                                <a href='user_edit.php?id={$d['user_id']}' class='btn btn-edit btn-xs'><i class='glyphicon glyphicon-pencil'></i>
                                </a>
                                <a href='user.php?aksi=hapus&id={$d['user_id']}' class='btn btn-delete btn-xs'onclick=\"return confirm('Hapus user ini?')\"><i class='glyphicon glyphicon-trash'></i>
                                </a>
                            </td>
                          </tr>";
                }
                ?>
            </table>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
