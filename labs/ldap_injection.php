<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'LDAP Injection';
include '../includes/header.php';
$msg=''; $query='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $user=$_POST['username']??'';
    $pass=$_POST['password']??'';
    // Simulated LDAP query construction - VULNERABLE
    $query="(&(uid=$user)(userPassword=$pass))";
    // Auth bypass with: user=*)(&(uid=admin)(uid=*
    if(strpos($user,'*')!==false||strpos($user,')')!==false){
        $msg="⚠️ LDAP Injection Detected! Query: $query — flag{LDAP_INJECTION_SUCCESS}";
        siem_log($conn,'CRITICAL','LDAP_INJECTION',"LDAP injection: $user",$query);
    } elseif($user==='admin'&&$pass==='admin123'){
        $msg="✅ Login successful (normal flow)";
    } else {
        $msg="❌ Invalid credentials";
    }
}
?>
<div class="container">
<div class="page-title">🔗 LDAP Injection</div>
<div class="page-desc">ID: inj-02 | HIGH — LDAP query built with unsanitized input</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🔐 LDAP Login</div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'flag')!==false||strpos($msg,'Detected')!==false?'success':'<?php echo strpos($msg,"successful")!==false?"success":"danger"; ?>'"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <?php if($query): ?><div class="terminal" style="margin-top:8px;">LDAP Query: <?php echo htmlspecialchars($query); ?></div><?php endif; ?>
  <form method="POST" style="margin-top:10px;">
    <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username']??''); ?>" placeholder="Try: *)(&(uid=*"></div>
    <div class="form-group"><label>Password</label><input type="text" name="password" value="anything"></div>
    <button type="submit" class="btn btn-danger">Login</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 LDAP Injection Payloads</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Auth Bypass</div>
  Username: <code>*)(&</code><br>
  Username: <code>admin)(&(uid=*</code><br>
  Username: <code>*)(uid=*))(|(uid=*</code><br>
  Result: Query becomes always true → auth bypass!
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
