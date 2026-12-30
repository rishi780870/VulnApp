<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'CRLF Injection';
include '../includes/header.php';
if(isset($_GET['url'])){
    $url=$_GET['url'];
    // VULNERABLE: unsanitized redirect
    header("Location: $url");
    siem_log($conn,'WARN','CRLF',"CRLF injection attempt: $url",$url);
}
?>
<div class="container">
<div class="page-title">↩️ CRLF Injection</div>
<div class="page-desc">ID: inj-04 | HIGH — Inject carriage return/line feed into HTTP headers</div>
<div class="card">
  <div class="card-title">🔗 Redirect Function (Vulnerable)</div>
  <form method="GET">
    <div class="form-group"><label>Redirect URL</label><input type="text" name="url" value="<?php echo htmlspecialchars($_GET['url']??'http://example.com'); ?>" placeholder="http://example.com"></div>
    <button type="submit" class="btn btn-warn">Redirect</button>
  </form>
</div>
<div class="hint-box hint-danger"><div class="hint-title">⚡ CRLF Payloads</div>
Inject header: <code>http://example.com%0d%0aSet-Cookie:session=hacked</code><br>
XSS via CRLF: <code>http://x.com%0d%0aContent-Type:text/html%0d%0a%0d%0a&lt;script&gt;alert(1)&lt;/script&gt;</code><br>
Log poisoning: <code>%0d%0a[FAKE LOG ENTRY] Admin logged in</code><br>
Burp: URL encode \r\n as %0d%0a in redirect parameter
</div>
</div>
<?php include '../includes/footer.php'; ?>
