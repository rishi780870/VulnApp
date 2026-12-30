<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once 'includes/db.php';
$page_title = 'Shop';
include 'includes/header.php';
$search = $_GET['search'] ?? '';
if($search){
    $res = mysqli_query($conn,"SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%'");
    siem_log($conn,'INFO','PRODUCT_SEARCH',"Product search: $search",$search);
} else {
    $res = mysqli_query($conn,"SELECT * FROM products");
}
$products = [];
while($r = mysqli_fetch_assoc($res)) $products[] = $r;
?>
<div class="container">
<div class="page-title">🛒 Shop</div>
<form method="GET" style="margin-bottom:16px;display:flex;gap:8px;">
  <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products... (try SQL injection!)" style="flex:1;">
  <button type="submit" class="btn btn-primary">Search</button>
</form>
<?php if($search): ?>
<div class="hint-box hint-danger"><div class="hint-title">⚡ SQLi in search</div>Try: <code>%' UNION SELECT 1,username,password,email,5,6 FROM users-- -</code></div>
<?php endif; ?>
<div class="grid-3">
<?php foreach($products as $p): ?>
<div class="card">
  <div style="font-size:32px;text-align:center;padding:16px;background:var(--bg3);border-radius:6px;margin-bottom:12px;">📦</div>
  <div style="font-weight:700;font-size:14px;"><?php echo htmlspecialchars($p['name']); ?></div>
  <div style="color:var(--danger);font-size:20px;font-weight:800;margin:6px 0;">₹<?php echo number_format($p['price'],2); ?></div>
  <div style="font-size:11px;color:var(--text2);margin-bottom:10px;"><?php echo htmlspecialchars($p['description']); ?></div>
  <form method="POST" action="/vulnapp/labs/bl_price.php">
    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
    <input type="hidden" name="price" value="<?php echo $p['price']; ?>">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="btn btn-danger" style="width:100%;">Buy Now (Try Price Tamper!)</button>
  </form>
</div>
<?php endforeach; ?>
</div>
</div>
<?php include 'includes/footer.php'; ?>
