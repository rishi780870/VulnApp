<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'HTTP Methods';
include '../includes/header.php';
$method=$_SERVER['REQUEST_METHOD'];
$output = "Method: $method\n";
if($method==='TRACE'){ $output.="TRACE enabled! Headers reflected:\n".print_r(getallheaders(),true); }
if($method==='PUT'){ $output.="PUT method allowed! Could write files."; }
if($method==='DELETE'){ $output.="DELETE method allowed!"; }
siem_log($conn,'WARN','HTTP_METHOD',"Unusual HTTP method: $method",'');
?>
<div class="container">
<div class="page-title">🔀 HTTP Method Testing</div>
<div class="page-desc">ID: http-02 | HIGH — Test TRACE, PUT, DELETE, OPTIONS methods</div>
<div class="card">
  <div class="card-title">Current Request Method: <span style="color:var(--danger);"><?php echo $method; ?></span></div>
  <div class="terminal"><?php echo htmlspecialchars($output); ?></div>
</div>
<div class="hint-box hint-danger"><div class="hint-title">⚡ Test with curl</div>
<code>curl -X TRACE http://localhost/vulnapp/labs/http_methods.php</code><br>
<code>curl -X OPTIONS http://localhost/vulnapp/ -v</code><br>
<code>curl -X PUT http://localhost/vulnapp/test.php -d "&lt;?php phpinfo(); ?&gt;"</code><br>
<code>curl -X DELETE http://localhost/vulnapp/index.php</code><br>
Burp: Change method in Repeater → check response
</div>
</div>
<?php include '../includes/footer.php'; ?>
