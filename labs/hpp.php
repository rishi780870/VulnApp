<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'HTTP Parameter Pollution';
include '../includes/header.php';
$user=$_GET['user']??'';
$action=$_GET['action']??'';
siem_log($conn,'WARN','HPP',"HPP test: user=$user action=$action",'');
?>
<div class="container">
<div class="page-title">🔄 HTTP Parameter Pollution</div>
<div class="page-desc">ID: inj-06 | MEDIUM — Duplicate parameters to bypass validation</div>
<div class="card">
  <div class="card-title">🔗 Test HPP</div>
  <div class="alert alert-info">URL: <code>?user=<?php echo htmlspecialchars($user); ?>&action=<?php echo htmlspecialchars($action); ?></code></div>
  <p style="font-size:12px;">user = <b><?php echo htmlspecialchars($user); ?></b> | action = <b><?php echo htmlspecialchars($action); ?></b></p>
</div>
<div class="hint-box hint-danger"><div class="hint-title">⚡ HPP Payloads</div>
<code>?user=john&user=admin</code> → PHP uses last value (admin)<br>
<code>?action=view&action=delete</code> → may bypass authorization<br>
<code>?token=valid&token=INVALID</code> → WAF sees first, app uses second<br>
Burp: Duplicate parameters, check which value app uses
</div>
</div>
<?php include '../includes/footer.php'; ?>
