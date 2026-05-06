<?php
session_start();
include("db_connect.php");

$cart = $_SESSION['cart'] ?? [];
$confirmed = isset($_POST['confirm']);
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
<style>
body{
margin:0;font-family:Arial;
background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
url('https://images.unsplash.com/photo-1540189549336-e6e99c3679fe') center/cover;
min-height:100vh}
.box{
width:380px;margin:90px auto;background:#fff;
padding:18px;border-radius:16px;
box-shadow:0 12px 35px rgba(0,0,0,.45)}
.row{display:flex;justify-content:space-between;margin:6px 0}
button{
width:100%;padding:8px;background:#e63946;
color:#fff;border:0;border-radius:20px}
.ok{text-align:center;color:green;font-weight:bold}
</style>
</head>
<body>
<div class="box">
<h3 align="center"><?= $confirmed?"Order Confirmed ✅":"Confirm Your Order" ?></h3>
<?php
foreach($cart as $id){
$q=mysqli_query($conn,"SELECT food_name,price FROM foods WHERE food_id=$id");
$f=mysqli_fetch_assoc($q);
$total += $f['price'];
echo "<div class='row'><span>{$f['food_name']}</span><span>₹{$f['price']}</span></div>";
}
$_SESSION['bill']=$total;
?>
<hr>
<b>Total Bill: ₹<?=$total?></b><br><br>
<?php if(!$confirmed){ ?>
<form method="post">
<button name="confirm">Confirm Order</button>
</form>
<?php } else { ?>
<p class="ok">Thank you for ordering!</p>
<?php $_SESSION['cart']=[]; } ?>
</div>
</body>
</html>
