<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Default Credentials';
include '../includes/header.php';
$msg='';
$defaults=[['admin','admin'],['admin','admin123'],['admin','password'],['admin','1234'],['root','root'],['test','test'],['guest','guest'],['bee','bug']];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u=$_POST['u']??''; $p=$_POST['p']??'';
    $res=mysqli_query($conn,"SELECT id,role FROM users WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($res)>0){
        $row=mysqli_fetch_assoc($res);
        $msg="✅ Default credential works! $u:$p (Role: {$row['role']}) — flag{DEFAULT_CREDS_$u}";
    } else $msg="❌ $u:$p — Doesn't work";
    siem_log($conn,'WARN','DEFAULT_CREDS',"Default creds test: $u:$p",'');
}
?>
<div class="container">
<div class="page-title">🔑 Default Credentials Testing</div>
<div class="page-desc">ID: auth-04 | HIGH — Application uses default/common credentials</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🔓 Test Default Credentials</div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'works')!==false?'success':'danger'; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Username</label><input type="text" name="u" value="<?php echo htmlspecialchars($_POST['u']??'admin'); ?>"></div>
    <div class="form-group"><label>Password</label><input type="text" name="p" value="<?php echo htmlspecialchars($_POST['p']??'admin'); ?>"></div>
    <button type="submit" class="btn btn-danger">Test</button>
  </form>
  <div style="margin-top:10px;display:flex;flex-wrap:wrap;gap:6px;">
  <?php foreach($defaults as $d): ?>
  <form method="POST" style="display:inline;">
    <input type="hidden" name="u" value="<?php echo $d[0]; ?>">
    <input type="hidden" name="p" value="<?php echo $d[1]; ?>">
    <button type="submit" class="btn btn-ghost btn-sm"><?php echo $d[0]; ?>:<?php echo $d[1]; ?></button>
  </form>
  <?php endforeach; ?>
  </div>
</div>
<div class="card">
  <div class="card-title">💡 Default Creds Testing</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Tools</div>
  Burp Intruder with credentials list<br>
  Hydra: <code>hydra -l admin -P /usr/share/wordlists/rockyou.txt localhost http-post-form "/vulnapp/login.php:username=^USER^&password=^PASS^:Invalid"</code><br>
  SecLists: Default credentials list
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
