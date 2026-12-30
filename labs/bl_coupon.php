<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Coupon Reuse';
include '../includes/header.php';
$msg=''; $total=1000;
$valid_coupons=['SAVE50'=>50,'DISCOUNT20'=>20,'FREE100'=>100];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $coupon=strtoupper($_POST['coupon']??'');
    // VULNERABLE: No one-time use enforcement
    if(isset($valid_coupons[$coupon])){
        $disc=$valid_coupons[$coupon];
        $final=$total-$disc;
        siem_log($conn,'WARN','BL_COUPON',"Coupon used (reusable!): $coupon discount=₹$disc",'');
        $msg="✅ Coupon applied! Discount: ₹{$disc} | Final: ₹{$final} — flag{COUPON_REUSE_EXPLOIT}";
    } else {
        $msg="❌ Invalid coupon!";
    }
}
?>
<div class="container">
<div class="page-title">🏦 Business Logic — Coupon Code Reuse</div>
<div class="page-desc">ID: bl-04 | MEDIUM — Coupons can be applied unlimited times!</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🎫 Apply Coupon</div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'flag')!==false?'success':'danger'; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <p style="margin-bottom:10px;">Order Total: <b>₹<?php echo $total; ?></b></p>
  <form method="POST">
    <div class="form-group"><label>Coupon Code</label><input type="text" name="coupon" placeholder="Enter coupon code"></div>
    <button type="submit" class="btn btn-danger">Apply</button>
  </form>
  <div class="hint-box hint-tip" style="margin-top:10px;"><div class="hint-title">💡 Valid Coupons</div>
  <code>SAVE50</code>, <code>DISCOUNT20</code>, <code>FREE100</code><br>
  Apply the same coupon multiple times — no enforcement!<br>
  Use Burp Intruder to automate 100 requests
  </div>
</div>
<div class="card">
  <div class="card-title">💡 BL Test Approach</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Attack</div>
  1. Find valid coupon code<br>
  2. Apply it once<br>
  3. Intercept in Burp Repeater<br>
  4. Send 10 times → 10x discount!<br>
  5. Turbo Intruder for race condition
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
