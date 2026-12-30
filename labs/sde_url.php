<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Sensitive Data in URL';
include '../includes/header.php';
// Pass sensitive data in URL - shows in logs, history, referrer
$token=$_GET['token']??base64_encode('user_id='.$_SESSION['user_id'].'&role='.$_SESSION['role']);
siem_log($conn,'WARN','SENSITIVE_URL',"Sensitive data in URL: token=$token",'');
?>
<div class="container">
<div class="page-title">🔗 Sensitive Data in URL</div>
<div class="page-desc">ID: sde-01 | MEDIUM — Sensitive data exposed in URL parameters</div>
<div class="card">
  <div class="card-title">⚠️ Current URL Contains Sensitive Data!</div>
  <div class="alert alert-warn">URL: <code><?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></code></div>
  <table>
    <tr><td>Token in URL</td><td><code><?php echo htmlspecialchars($token); ?></code></td></tr>
    <tr><td>Decoded</td><td><code><?php echo htmlspecialchars(base64_decode($token)); ?></code></td></tr>
    <tr><td>Risks</td><td>Browser history, server logs, Referer header leakage</td></tr>
  </table>
  <a href="?token=<?php echo urlencode($token); ?>" class="btn btn-danger" style="margin-top:10px;">Reload with token in URL</a>
</div>
</div>
<?php include '../includes/footer.php'; ?>
