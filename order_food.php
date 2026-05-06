<?php
include("db_connect.php");
session_start();
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if(isset($_POST['add'])) $_SESSION['cart'][] = $_POST['add'];
if(isset($_POST['order']) && count($_SESSION['cart']) > 0){
    $msg = "Order Placed Successfully!";
    header("refresh:2;url=order_success.php");
}
if(isset($_POST['order']) && count($_SESSION['cart']) == 0){
    $err = "Cart is empty!";
}
?>
<html>
    <head>
        <style>
body{background:linear-gradient(#0006,#0006),url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5') center/cover;font-family:Arial}
.box{width:430px;
margin:60px auto;
background:#fff;
padding:18px;border-radius:16px;
box-shadow:0 12px 35px #0006}
.card{display:flex;
justify-content:space-between;padding:8px;border-bottom:1px solid #eee}
button{background:#d62828;color:#fff;border:0;padding:6px 12px;border-radius:6px}
.msg{text-align:center;color:green}.err{text-align:center;color:red}
</style></head><body>
<div class=box><h2 align=center>Click2Eat</h2><?php if(isset($msg))echo"<p class=msg>$msg</p>";if(isset($err))echo"<p class=err>$err</p>";?>
<?php $q=mysqli_query($conn,"SELECT * FROM foods");while($r=mysqli_fetch_assoc($q))echo"<div class=card>{$r['food_name']}<form method=post style=display:inline><input type=hidden name=add value={$r['food_id']}><button>Add</button></form></div>";?>
<form method=post><button name=order style=width:100%;margin-top:8px>Place Order (<?=count($_SESSION['cart'])?>)</button></form>
</div>
</body>
</html>














