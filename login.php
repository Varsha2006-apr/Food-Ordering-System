<?php 
session_start();
include("db_connect.php");
$msg="";$ok=false;if($_POST){$q=mysqli_query($conn,"SELECT * FROM users WHERE email='$_POST[email]'");
$u=mysqli_fetch_assoc($q);
if($u&&password_verify($_POST['password'],$u['password'])){$_SESSION['uid']=$u['id'];
$msg="Login Successful";
$ok=true;
}else $msg="Invalid Login";
}
?>
<html>
    <head>
        <style>
body{background:linear-gradient(#0009,#0009),url('https://images.unsplash.com/photo-1550547660-d9450f859349') center/cover;font-family:Arial;height:100vh;display:flex;justify-content:center;align-items:center}
.box{width:340px;background:#fff;padding:20px;border-radius:10px;box-shadow:0 8px 25px #0005}
input,button{width:100%;padding:8px;margin:5px}button{background:#198754;color:#fff;border:0}
.msg{text-align:center;color:green}.err{text-align:center;color:red}
</style>
</head>
<body>
<div class=box><h2 align=center>Food Ordering System</h2>
<?php
 if($msg)echo"<p class='".($ok?"msg":"err")."'>$msg</p>";
 ?>
<form method="post">
<input name="email" type="email" placeholder="Email" required
value="<?= $_POST['email'] ?? '' ?>" <?= $ok?'readonly':'' ?>>
<?php if(!$ok){ ?>
<input name="password" type="password" placeholder="Password" required>
<button>Login</button>
<?php } ?>
</form>
</body>
</html>




