<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Command Injection POST';
include '../includes/header.php';
$output='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $host=$_POST['host']??'';
    $cmd=(PHP_OS_FAMILY==='Linux')?"nslookup $host":"nslookup $host";
    $output=shell_exec($cmd.' 2>&1');
    siem_log($conn,'CRITICAL','CMDI_POST',"CMDi POST: $host",$cmd);
}
?>
<div class="container">
<div class="page-title">💻 Command Injection — POST</div>
<div class="page-desc">ID: cmdi-02 | CRITICAL — DNS lookup tool vulnerable to CMDi</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🌐 DNS Lookup Tool</div>
  <form method="POST">
    <div class="form-group"><label>Hostname</label><input type="text" name="host" value="<?php echo htmlspecialchars($_POST['host']??'google.com'); ?>"></div>
    <button type="submit" class="btn btn-danger">🔍 Lookup</button>
  </form>
  <?php if($output): ?><div class="terminal" style="margin-top:10px;"><?php echo htmlspecialchars($output); ?></div><?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 CMDi POST Payloads</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Payloads</div>
  <code>google.com & whoami</code><br>
  <code>google.com; cat /etc/passwd</code><br>
  <code>google.com | id</code><br>
  Blind: <code>google.com & ping -n 5 127.0.0.1</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
