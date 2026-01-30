<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Informasi Penjualan</title>

<!-- GOOGLE FONT POPPINS -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    margin:0;
    min-height:100vh;
    background:linear-gradient(135deg,#f0f9ff,#e0f2fe,#bae6fd);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* CONTAINER */
.login-container{
    width:100%;
    max-width:900px;
    height:520px;
    background:#fff;
    border-radius:30px;
    display:flex;
    overflow:hidden;
    box-shadow:0 30px 70px rgba(0,0,0,.15);
    animation:fadeScale .9s ease;
}

/* LEFT */
.login-left{
    width:50%;
    background:linear-gradient(135deg,#7dd3fc,#38bdf8,#0ea5e9);
    color:#fff;
    padding:55px;
    position:relative;
}

.login-left h1{
    font-size:34px;
    margin:0;
    font-weight:600;
}

.login-left p{
    margin-top:15px;
    font-size:14px;
    max-width:300px;
    opacity:.95;
}

/* CIRCLE */
.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,.22);
    animation:float 6s ease-in-out infinite;
}

.circle.small{
    width:80px;
    height:80px;
    bottom:70px;
    left:50px;
}

.circle.medium{
    width:150px;
    height:150px;
    bottom:-45px;
    left:150px;
}

.circle.large{
    width:230px;
    height:230px;
    top:-90px;
    right:-90px;
}

/* RIGHT */
.login-right{
    width:50%;
    padding:60px 55px;
    animation:slideRight .9s ease;
}

.login-right h2{
    margin-bottom:8px;
    font-weight:600;
    color:#0284c7;
}

.login-right p{
    font-size:13px;
    color:#64748b;
    margin-bottom:28px;
}

/* FORM */
.form-group{
    position:relative;
    margin-bottom:18px;
}

.form-group i{
    position:absolute;
    top:50%;
    left:15px;
    transform:translateY(-50%);
    color:#94a3b8;
}

.form-control{
    width:100%;
    height:46px;
    padding-left:42px;
    border-radius:25px;
    border:1px solid #e5e7eb;
    outline:none;
    transition:.3s;
}

.form-control:focus{
    border-color:#7dd3fc;
    box-shadow:0 0 0 3px rgba(125,211,252,.35);
}

/* OPTIONS */
.options{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    margin:12px 0 22px;
    color:#64748b;
}

.options a{
    color:#0284c7;
    text-decoration:none;
}

/* BUTTON */
.btn-login{
    width:100%;
    height:46px;
    border:none;
    border-radius:25px;
    background:linear-gradient(135deg,#7dd3fc,#38bdf8);
    color:#fff;
    font-weight:500;
    cursor:pointer;
    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 22px rgba(56,189,248,.4);
}

/* FOOTER */
.footer{
    text-align:center;
    margin-top:22px;
    font-size:11px;
    color:#94a3b8;
}

/* ANIMATION */
@keyframes fadeScale{
    from{opacity:0;transform:scale(.92)}
    to{opacity:1;transform:scale(1)}
}

@keyframes slideRight{
    from{opacity:0;transform:translateX(45px)}
    to{opacity:1;transform:translateX(0)}
}

@keyframes float{
    0%,100%{transform:translateY(0)}
    50%{transform:translateY(-18px)}
}

/* RESPONSIVE */
@media(max-width:768px){
    .login-container{
        flex-direction:column;
        height:auto;
    }
    .login-left,.login-right{
        width:100%;
    }
}
</style>
</head>

<body>

<div class="login-container">

    <!-- LEFT -->
    <div class="login-left">
        <h1>WELCOME</h1>
        <p>Kelola sistem informasi penjualan dengan mudah, aman, dan efisien.</p>

        <div class="circle small"></div>
        <div class="circle medium"></div>
        <div class="circle large"></div>
    </div>

    <!-- RIGHT -->
    <div class="login-right">

        <h2>Sign In</h2>
        <p>Masukkan username dan password kamu</p>

        <?php
        if(isset($_GET['pesan'])){
            if($_GET['pesan']=="gagal"){
                echo "<p style='color:red;font-size:13px'>Username atau Password salah</p>";
            }
        }
        ?>

        <form method="post" action="login.php">

            <div class="form-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <div class="form-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <div class="options">
                <label><input type="checkbox"> Remember</label>
                <a href="#">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <div class="footer">
            © 2026 Sistem Informasi Penjualan
        </div>

    </div>

</div>

</body>
</html>
