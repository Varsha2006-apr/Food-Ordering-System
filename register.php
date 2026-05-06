<?php 
include("db_connect.php");
$msg="";
if($_POST)
{mysqli_query($conn,"INSERT INTO users VALUES(NULL,'$_POST[name]','$_POST[email]','".password_hash($_POST['password'],PASSWORD_DEFAULT)."','$_POST[role]')");
$msg="Registered Successfully";}?>
<html>
    <head>
        <style>
  body{background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092') center/cover;font-family:Arial;height:100vh;display:flex;align-items:center;justify-content:center}.box{width:360px;background:rgba(255,255,255,.95);padding:20px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.4)}
input,select,button{width:100%;padding:8px;margin:5px}button{background:#e63946;color:#fff;border:0}.msg{text-align:center;color:green}
</style>
</head>
<body>
<div class=box><h2 align=center>Food Ordering System</h2><h1 align=center>Register</h1>
<?php if($msg)echo"<p class=msg>$msg</p>";
if($msg){
if($msg){ ?>
<div class="inner-box">
   
</div>
<?php } 
}
?>
<form method="post">
<input name="name" placeholder="Name" required value="<?= $_POST['name'] ?? '' ?>" <?= $msg?'readonly':'' ?>>
<input name="email" type="email" placeholder="Email" required value="<?= $_POST['email'] ?? '' ?>" <?= $msg?'readonly':'' ?>>
<input name="password" type="password" placeholder="Password" <?= $msg?'hidden':'' ?> required>

<select name="role" <?= $msg?'disabled':'' ?>>
<option><?= $_POST['role'] ?? 'Customer' ?></option>
</select>

<?php if(!$msg){ ?>
<button>Register</button>
<?php } ?>
</form>

