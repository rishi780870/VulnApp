<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Business Logic Price';
include '../includes/header.php';
$msg=''; $products=[];
$res=mysqli_query($conn,"SELECT * FROM products");
while($r=mysqli_fetch_assoc($res)) $products[]=$r;
if($_SERVER['REQUEST_METHOD']==='POST'){
    $pid=(int)$_POST['product_id'];
    $price=$_POST['price']; // CLIENT-SUPPLIED PRICE - VULNERABLE!
    $qty=(int)$_POST['quantity'];
    // No server-side price validation!
    $total=$price*$qty;
    $pname='';
    foreach($products as $p){ if($p['id']==$pid){$pname=$p['name'];$actual=$p['price'];} }
    mysqli_query($conn,"INSERT INTO orders (user_id,product_id,quantity,price,total) VALUES ({$_SESSION['user_id']},$pid,$qty,'$price','$total')");
    siem_log($conn,'CRITICAL','BL_PRICE',"Price manipulation: $pname actual=₹$actual sent=₹$price",'');
    $msg="Order placed! {$pname} x{$qty} @ ₹{$price} each = Total: ₹{$total}";
    if($price<$actual) $msg.=" 🎉 FLAG: You bought ₹{$actual} item for ₹{$price}! flag{PRICE_MANIPULATION}";
}
?>
<div class="container">
<div class="page-title">🏦 Business Logic — Price Manipulation</div>
<div class="page-desc">ID: bl-01 | CRITICAL — Server trusts client-supplied price!</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🛒 Purchase Product</div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'FLAG')!==false?'success':'warn'; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Product</label><select name="product_id" onchange="">
      <?php foreach($products as $p): ?><option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?> — ₹<?php echo $p['price']; ?></option><?php endforeach; ?>
    </select></div>
    <div class="form-group"><label>Price (₹) — TAMPER THIS IN BURP!</label><input type="number" name="price" value="89990" step="0.01"></div>
    <div class="form-group"><label>Quantity</label><input type="number" name="quantity" value="1" min="1"></div>
    <button type="submit" class="btn btn-danger">💳 Buy Now</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 Price Manipulation</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Attack Steps</div>
  1. Add product to cart<br>
  2. Intercept POST in Burp<br>
  3. Change <code>price=89990</code> to <code>price=1</code><br>
  4. Forward → Order placed at ₹1!<br>
  Also try: <code>price=-1</code> for credit!
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
