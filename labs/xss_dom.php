<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
$page_title = 'XSS DOM Based';
include '../includes/header.php';
?>
<div class="container">
<div class="page-title">🌐 XSS — DOM Based</div>
<div class="page-desc">ID: xss-04 | HIGH — JavaScript reads URL hash and writes to DOM unsafely</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">👋 Welcome Message</div>
  <div id="welcome" style="padding:14px;background:var(--bg3);border-radius:6px;min-height:50px;">Enter your name in URL hash...</div>
  <div style="margin-top:12px;">
    <a href="#<script>alert(1)</script>" class="btn btn-danger btn-sm">Test Payload 1</a>
    <a href="#<img src=x onerror=alert(document.cookie)>" class="btn btn-warn btn-sm" style="margin-left:8px;">Test Payload 2</a>
  </div>
</div>
<div class="card">
  <div class="card-title">💡 DOM XSS Explained</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ How to Test</div>
  URL: <code>http://localhost/vulnapp/labs/xss_dom.php#&lt;script&gt;alert(1)&lt;/script&gt;</code><br>
  Or: <code>#&lt;img src=x onerror=alert(document.cookie)&gt;</code><br>
  Burp: DOM Invader tool finds DOM XSS sinks
  </div>
</div>
</div>
</div>
<script>
// INTENTIONALLY VULNERABLE DOM XSS
var hash = location.hash.slice(1);
if(hash) {
    document.getElementById('welcome').innerHTML = 'Welcome, ' + decodeURIComponent(hash) + '!';
}
</script>
<?php include '../includes/footer.php'; ?>
