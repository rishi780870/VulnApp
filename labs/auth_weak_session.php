<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Weak Session Token';
include '../includes/header.php';
// Weak predictable token
$weak_token = md5($_SESSION['user_id'] . 'salt123');
$time_token = base64_encode('user_id='.$_SESSION['user_id'].'&time='.time());
?>
<div class="container">
<div class="page-title">🔒 Broken Auth — Weak Session Token</div>
<div class="page-desc">ID: auth-02 | HIGH — Predictable/weak session tokens</div>
<div class="card">
  <div class="card-title">🔑 Your Tokens</div>
  <table>
    <tr><td>PHP Session ID</td><td><code><?php echo session_id(); ?></code></td></tr>
    <tr><td>Weak Token (md5 of user_id)</td><td><code><?php echo $weak_token; ?></code></td></tr>
    <tr><td>Time-based Token (base64)</td><td><code><?php echo $time_token; ?></code></td></tr>
    <tr><td>Decoded Time Token</td><td><code><?php echo base64_decode($time_token); ?></code></td></tr>
  </table>
  <div class="hint-box hint-danger" style="margin-top:12px;"><div class="hint-title">⚡ Attacks</div>
  1. Decode base64 token → modify user_id → re-encode → send<br>
  2. Predict md5 token: <code>md5(1 + 'salt123')</code> = admin token<br>
  3. Use Burp Sequencer to analyze session token entropy
  </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
