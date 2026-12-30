<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Password Reset Flaw';
include '../includes/header.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email=$_POST['email']??'';
    $res=mysqli_query($conn,"SELECT id,username FROM users WHERE email='$email'");
    $user=mysqli_fetch_assoc($res);
    if($user){
        // WEAK TOKEN - predictable!
        $token=md5($user['username'].'secret');
        $msg="Reset link sent! (Demo) Token: $token | Link: /reset.php?token=$token&user={$user['id']}";
        siem_log($conn,'WARN','AUTH_RESET',"Password reset for: $email token=$token",'');
    } else {
        $msg="❌ Email not found! (Enumerable!)";
    }
}
$token_user = $_GET['user']??'';
$token_val = $_GET['token']??'';
$reset_msg='';
if($token_user && $token_val){
    $res=mysqli_query($conn,"SELECT username FROM users WHERE id=$token_user");
    $u=mysqli_fetch_assoc($res);
    if($u && md5($u['username'].'secret')===$token_val){
        $reset_msg="✅ Token valid! You can reset password for: {$u['username']} — flag{WEAK_RESET_TOKEN}";
    }
}
?>
<div class="container">
<div class="page-title">🔑 Password Reset Flaws</div>
<div class="page-desc">ID: auth-03 | HIGH — Weak/predictable reset token + email enumeration</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">📧 Forgot Password</div>
  <?php if($reset_msg): ?><div class="alert alert-success"><?php echo htmlspecialchars($reset_msg); ?></div><?php endif; ?>
  <?php if($msg): ?><div class="alert alert-warn"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Email</label><input type="email" name="email" placeholder="user@example.com" value="<?php echo htmlspecialchars($_POST['email']??'admin@vulnapp.com'); ?>"></div>
    <button type="submit" class="btn btn-danger">Send Reset Link</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 Reset Token Attacks</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Vulnerabilities</div>
  1. Email enumeration ("not found" error)<br>
  2. Weak token: <code>md5(username + 'secret')</code><br>
  3. Token never expires<br>
  4. Crack token: <code>md5('admin'+'secret')</code><br>
  PHP: <code>echo md5('adminsecret');</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
