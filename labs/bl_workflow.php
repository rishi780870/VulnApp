<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Workflow Bypass';
include '../includes/header.php';
$step=(int)($_GET['step']??1);
// VULNERABLE: No check if previous steps were completed
$msg='';
if($step===3 && !isset($_SESSION['payment_done'])){
    $msg="⚠️ You skipped the payment step! flag{WORKFLOW_BYPASS} — Order placed without payment!";
    siem_log($conn,'CRITICAL','BL_WORKFLOW',"Workflow bypass - skipped payment step",'');
}
if($step===2) $_SESSION['step1_done']=true;
if($step===3 && isset($_SESSION['step1_done'])) { $msg="Normally: complete purchase. Try going directly to step 3!"; }
?>
<div class="container">
<div class="page-title">🏦 Business Logic — Workflow Bypass</div>
<div class="page-desc">ID: bl-03 | HIGH — Skip payment step by directly accessing step 3</div>
<div class="card">
  <div class="card-title">🛒 3-Step Checkout</div>
  <div style="display:flex;gap:0;margin-bottom:20px;">
    <?php foreach([1=>'Cart',2=>'Payment',3=>'Confirm'] as $s=>$n): ?>
    <div style="flex:1;padding:10px;text-align:center;background:<?php echo $step==$s?'var(--danger)':'var(--bg3)'; ?>;border:1px solid var(--border);">
      Step <?php echo $s; ?>: <?php echo $n; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'flag')!==false?'success':'warn'; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <?php if($step===1): ?>
  <p>Items in cart: MacBook Pro (₹89,990)</p>
  <a href="?step=2" class="btn btn-primary" style="margin-top:10px;">Next: Payment →</a>
  <?php elseif($step===2): ?>
  <div class="form-group"><label>Card Number</label><input type="text" placeholder="4111 1111 1111 1111"></div>
  <a href="?step=3" class="btn btn-danger">Pay ₹89,990</a>
  <?php else: ?>
  <div class="alert alert-success">✅ Order Confirmed! <?php echo htmlspecialchars($msg); ?></div>
  <?php endif; ?>
  <div class="hint-box hint-danger" style="margin-top:14px;"><div class="hint-title">⚡ Bypass</div>
  Go directly to: <code>?step=3</code> without going through payment step 2!
  </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
