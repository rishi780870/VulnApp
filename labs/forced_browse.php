<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Forced Browsing';
include '../includes/header.php';
// Shows admin data regardless of role - no authorization
$users_count=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM users"))['c'];
$logs_count=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM siem_logs"))['c'];
siem_log($conn,'CRITICAL','FORCED_BROWSE',"Forced browsing to admin panel by: {$_SESSION['username']}",'');
?>
<div class="container">
<div class="page-title">🔓 Forced Browsing — Admin Panel Access</div>
<div class="page-desc">ID: idor-04 | CRITICAL — Admin panel accessible without admin role check!</div>
<div class="alert alert-danger">⚠️ You accessed the admin panel as: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b> (Role: <?php echo $_SESSION['role']; ?>) — No authorization check exists!</div>
<div class="flag-box">🎉 FLAG: flag{FORCED_BROWSE_ADMIN_ACCESS} — Admin panel accessed without admin role!</div>
<div class="grid-3" style="margin-top:16px;">
  <div class="card"><div class="card-title">👥 Total Users</div><div style="font-size:32px;font-weight:800;color:var(--danger);"><?php echo $users_count; ?></div></div>
  <div class="card"><div class="card-title">📋 SIEM Events</div><div style="font-size:32px;font-weight:800;color:var(--warn);"><?php echo $logs_count; ?></div></div>
  <div class="card"><div class="card-title">🔑 Server Info</div><div style="font-size:12px;"><?php echo htmlspecialchars(php_uname()); ?></div></div>
</div>
<div class="hint-box hint-tip" style="margin-top:14px;"><div class="hint-title">💡 How to Find Forced Browsing</div>
Use ffuf/dirbuster to enumerate URLs<br>
<code>ffuf -w wordlist.txt -u http://localhost/vulnapp/FUZZ</code><br>
<code>ffuf -w wordlist.txt -u http://localhost/vulnapp/labs/FUZZ.php</code>
</div>
</div>
<?php include '../includes/footer.php'; ?>
