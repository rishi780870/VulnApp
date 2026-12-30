<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Business Logic Quantity';
include '../includes/header.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $qty=(int)$_POST['quantity'];
    $price=999.00;
    $total=$qty*$price;
    siem_log($conn,'CRITICAL','BL_QUANTITY',"Negative quantity: qty=$qty total=$total",'');
    if($qty<0) $msg="💰 Refund of ₹".abs($total)." applied! flag{NEGATIVE_QUANTITY_EXPLOIT}";
    else $msg="Order: {$qty}x ₹{$price} = ₹{$total}";
}
?>
<div class="container">
<div class="page-title">🏦 Business Logic — Negative Quantity</div>
<div class="page-desc">ID: bl-02 | HIGH — No validation on quantity, try negative values!</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🛒 Order Headphones (₹999)</div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'flag')!==false?'success':'warn'; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Quantity (try negative!)</label><input type="number" name="quantity" value="1"></div>
    <button type="submit" class="btn btn-danger">Order</button>
  </form>
  <div class="hint-box hint-danger" style="margin-top:10px;"><div class="hint-title">⚡ Try</div>
  quantity=-1 → Get refund without returning!<br>
  Burp: Change quantity to -100 for big refund
  </div>
</div>
<div class="card">
  <div class="card-title">💡 Other BL Tests</div>
  <div class="hint-box hint-tip"><div class="hint-title">Business Logic Flaws</div>
  • Coupon code reuse<br>
  • Skip payment step<br>
  • Race conditions (double purchase)<br>
  • Workflow bypass (admin without login)
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
