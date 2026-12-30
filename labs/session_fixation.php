<?php
require_once '../includes/db.php';
$page_title = 'Session Fixation';
include '../includes/header.php';
// Accept session ID from GET - VULNERABLE SESSION FIXATION
if(isset($_GET['PHPSESSID'])){
    session_id($_GET['PHPSESSID']);
}
session_start();
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u=$_POST['username']??''; $p=$_POST['password']??'';
    $res=mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($res)>0){
        $user=mysqli_fetch_assoc($res);
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        // NO session_regenerate_id() - VULNERABLE!
        $msg="Logged in as: {$user['username']} | Session ID: ".session_id();
        siem_log($conn,'CRITICAL','SESSION_FIXATION',"Session fixation: SID=".session_id()." user={$user['username']}",'');
    } else $msg="Invalid credentials";
}
?>
<div class="container">
<div class="page-title">🔒 Session Fixation</div>
<div class="page-desc">ID: sess-01 | HIGH — Session ID accepted from URL, not regenerated after login</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🔐 Login (Session Fixation Vulnerable)</div>
  <div class="alert alert-warn">Current Session ID: <code><?php echo session_id(); ?></code></div>
  <?php if($msg): ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Username</label><input type="text" name="username" value="admin"></div>
    <div class="form-group"><label>Password</label><input type="password" name="password" value="admin123"></div>
    <button type="submit" class="btn btn-danger">Login</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 Session Fixation Attack</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Attack Steps</div>
  1. Choose a session ID: <code>FIXED123</code><br>
  2. Send victim: <code>?PHPSESSID=FIXED123</code><br>
  3. Victim logs in with that fixed session<br>
  4. Attacker uses same ID → Hijacked!<br>
  Try: <code>?PHPSESSID=attacker_controlled_id</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
