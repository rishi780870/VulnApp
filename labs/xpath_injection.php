<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'XPath Injection';
include '../includes/header.php';
$msg=''; $query='';
$xml_data='<?xml version="1.0"?><users><user><name>admin</name><password>admin123</password><role>admin</role></user><user><name>john</name><password>password</password><role>user</role></user></users>';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $user=$_POST['username']??''; $pass=$_POST['password']??'';
    $query="/users/user[name/text()='$user' and password/text()='$pass']";
    $xml=simplexml_load_string($xml_data);
    $result=@$xml->xpath($query);
    if($result && count($result)>0){
        $msg="✅ Login OK: ".$result[0]->name;
        if(strpos($user,"'")!==false||strpos($user,'or')!==false) $msg.=" — flag{XPATH_INJECTION}";
    } else $msg="❌ Invalid credentials";
    siem_log($conn,'WARN','XPATH',"XPath injection: $user",$query);
}
?>
<div class="container">
<div class="page-title">📐 XPath Injection</div>
<div class="page-desc">ID: inj-03 | HIGH — XPath query built with unsanitized input</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🔐 XML-Based Login</div>
  <?php if($msg): ?><div class="alert alert-<?php echo strpos($msg,'OK')!==false?'success':'danger'; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <?php if($query): ?><div class="terminal" style="margin-top:8px;">XPath: <?php echo htmlspecialchars($query); ?></div><?php endif; ?>
  <form method="POST" style="margin-top:10px;">
    <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username']??''); ?>" placeholder="Try: ' or '1'='1"></div>
    <div class="form-group"><label>Password</label><input type="text" name="password" value="anything"></div>
    <button type="submit" class="btn btn-danger">Login</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 XPath Payloads</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Payloads</div>
  Username: <code>' or '1'='1</code><br>
  Username: <code>admin' or '1'='1</code><br>
  Password: <code>x' or '1'='1</code><br>
  Dump: <code>' or 1=1 or 'a'='a</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
