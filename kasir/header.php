<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
    body{
        font-family: 'Poppins', sans-serif;
        background: #f0f9ff; /* sky blue pastel */
    }

    .navbar-custom{
        background-color: #ffffff;
        border-bottom: 2px solid #bae6fd; /* garis bawah sky blue */
    }

    .navbar-brand{
        color: #0284c7 !important; /* sky blue */
        font-weight: 600;
    }

    .navbar-nav > li > a{
        color: #0369a1 !important;
        font-weight: 500;
    }

    .navbar-nav > li > a:hover,
    .navbar-nav > .active > a{
        background: #e0f2fe !important;
        color: #0284c7 !important;
    }

    .navbar-text{
        color: #0369a1 !important;
    }

    .dropdown-menu > li > a:hover{
        background: #e0f2fe;
    }
    </style>
</head>

<body>
<?php
   session_start();
   if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
       header("location:../index.php?pesan=belum_login");
       exit();
   }

   // cek hak akses kasir
   if($_SESSION['user_status'] != 2){
       echo "Anda bukan kasir!";
       exit();
   }
?>

<nav class="navbar navbar-custom" style="border-radius:0;">
    <div class="container-fluid">

        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">
                <i class="glyphicon glyphicon-shopping-cart"></i> PENJUALAN
            </a>
        </div>

        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <li class="active">
                    <a href="index.php">
                        <i class="glyphicon glyphicon-home"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="penjualan.php">
                        <i class="glyphicon glyphicon-random"></i> Penjualan
                    </a>
                </li>

                <li>
                    <a href="laporan.php">
                        <i class="glyphicon glyphicon-list-alt"></i> Laporan
                    </a>
                </li>

                <li>
                    <a href="../logout.php">
                        <i class="glyphicon glyphicon-log-out"></i> Logout
                    </a>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
                <li>
                    <p class="navbar-text">
                        Halo, <b><?php echo $_SESSION['username']; ?></b>
                    </p>
                </li>
            </ul>
        </div>

    </div>
</nav>
