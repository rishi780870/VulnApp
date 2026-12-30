<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Brute Force';
include '../includes/header.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $user=$_POST['username']??'';
    $pass=$_POST['password']??'';
    // NO RATE LIMITING, NO LOCKOUT - VULNERABLE
    $res=mysqli_query($conn,"SELECT id FROM users WHERE username='$user' AND password='$pass'");
    if(mysqli_num_rows($res)>0) $msg="✅ Login SUCCESS! Password: $pass — flag{BRUTE_FORCE_SUCCESS}";
    else $msg="❌ Failed. Try another password.";
    siem_log($conn,'WARN','BRUTE_FORCE',"Brute force attempt: $user:$pass",'');
}
?>
<div class="container">
<div class="page-title">💪 Brute Force — No Lockout</div>
<div class="page-desc">ID: auth-05 | HIGH — No rate limiting or account lockout!</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🔓 Login (No Lockout)</div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'SUCCESS')!==false?'success':'danger'; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Username</label><input type="text" name="username" value="admin"></div>
    <div class="form-group"><label>Password</label><input type="text" name="password" placeholder="Guess password..."></div>
    <button type="submit" class="btn btn-danger">Login</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 Burp Intruder Brute Force</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Steps</div>
  1. Intercept POST login in Burp<br>
  2. Send to Intruder<br>
  3. Mark §password§ position<br>
  4. Load rockyou.txt wordlist<br>
  5. Attack → Find "Login SUCCESS" in response<br>
  Hint: admin password is <code>admin123</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
