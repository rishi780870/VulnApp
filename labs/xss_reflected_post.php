<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'XSS Reflected POST';
include '../includes/header.php';
$search='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $search=$_POST['search']??'';
    siem_log($conn,'ALERT','XSS_POST',"XSS POST attempt: $search",$search);
}
?>
<div class="container">
<div class="page-title">🔥 XSS — Reflected (POST)</div>
<div class="page-desc">ID: xss-02 | HIGH — POST parameter reflected without sanitization</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🔍 Search</div>
  <form method="POST">
    <div class="form-group"><label>Search Query</label><input type="text" name="search" value="" placeholder="Search..."></div>
    <button type="submit" class="btn btn-danger">Search</button>
  </form>
  <?php if($search): ?>
  <div style="margin-top:12px;">Search results for: <?php echo $search; ?></div>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 Payloads</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ POST XSS</div>
  <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code><br>
  <code>&lt;img src=x onerror=alert(1)&gt;</code><br>
  Burp: Intercept POST → Modify search param
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
