<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'User Enumeration';
include '../includes/header.php';
$msg=''; $time_taken=0;
if($_SERVER['REQUEST_METHOD']==='POST'){
    $user=$_POST['username']??'';
    $pass=$_POST['password']??'';
    $start=microtime(true);
    $res=mysqli_query($conn,"SELECT id,password FROM users WHERE username='$user'");
    $row=mysqli_fetch_assoc($res);
    if($row){
        if($row['password']===$pass){ $msg='✅ Login successful!'; }
        else { $msg='❌ Invalid password.'; } // Different error = enumerable!
    } else {
        usleep(1000); // Shorter sleep - no DB query
        $msg='❌ Invalid username or password.';
    }
    $time_taken=round((microtime(true)-$start)*1000,2);
    siem_log($conn,'WARN','AUTH_ENUM',"Enumeration attempt: $user",'');
}
?>
<div class="container">
<div class="page-title">🔍 User Enumeration</div>
<div class="page-desc">ID: auth-01 | MEDIUM — Different error messages reveal valid usernames</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🔐 Login Test</div>
  <form method="POST">
    <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username']??''); ?>" placeholder="Try: admin, john, test, xyz123"></div>
    <div class="form-group"><label>Password</label><input type="password" name="password" value="wrongpass"></div>
    <button type="submit" class="btn btn-danger">Test Login</button>
  </form>
  <?php if($msg): ?>
  <div class="alert alert-<?php echo strpos($msg,'Invalid password')!==false?'warn':(strpos($msg,'successful')!==false?'success':'danger'); ?>" style="margin-top:10px;">
    <?php echo htmlspecialchars($msg); ?>
    <?php if($time_taken): ?> <span style="font-size:11px;float:right;">⏱️ <?php echo $time_taken; ?>ms</span><?php endif; ?>
  </div>
  <?php if(strpos($msg,'Invalid password')!==false): ?>
  <div class="flag-box">🎉 "Invalid password" = USERNAME EXISTS! flag{USER_ENUMERATED}</div>
  <?php endif; ?>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 Enumeration Techniques</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Detection Methods</div>
  <b>Different errors:</b> "Invalid password" vs "Invalid username"<br>
  <b>Response time:</b> Valid user = longer (DB query)<br>
  <b>Burp Intruder:</b> Fuzz usernames, check response diff<br>
  <b>Valid users:</b> admin, john, jane, test, bee, guest
  </div>
  <div class="hint-box hint-tip" style="margin-top:8px;"><div class="hint-title">🔧 Burp Intruder Steps</div>
  1. POST /labs/auth_enum.php<br>
  2. Intruder → mark §username§<br>
  3. Payload: common usernames list<br>
  4. Attack → Filter by response length/content
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
