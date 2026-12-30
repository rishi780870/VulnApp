<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Cookie Misconfig';
include '../includes/header.php';
// Set intentionally misconfigured cookies
setcookie('user_id', $_SESSION['user_id'], 0, '/', '', false, false); // No Secure, No HttpOnly
setcookie('role', $_SESSION['role'], 0, '/', '', false, false);
setcookie('remember_token', base64_encode($_SESSION['username'].':'.'password'), 0, '/');
siem_log($conn,'WARN','COOKIE_FLAGS',"Insecure cookies set for: {$_SESSION['username']}",'');
?>
<div class="container">
<div class="page-title">🍪 Cookie Misconfiguration</div>
<div class="page-desc">ID: sess-02 | HIGH — Cookies missing HttpOnly, Secure, SameSite flags</div>
<div class="card">
  <div class="card-title">🍪 Current Cookies (check DevTools → Application → Cookies)</div>
  <div class="alert alert-warn">Insecure cookies have been set! Open DevTools (F12) → Application → Cookies to see them!</div>
  <table>
    <thead><tr><th>Cookie</th><th>Value</th><th>HttpOnly</th><th>Secure</th><th>SameSite</th><th>Issue</th></tr></thead>
    <tbody>
      <tr><td>user_id</td><td><?php echo $_SESSION['user_id']; ?></td><td><span class="badge badge-danger">NO ✗</span></td><td><span class="badge badge-danger">NO ✗</span></td><td><span class="badge badge-danger">None</span></td><td>XSS can steal, CSRF possible</td></tr>
      <tr><td>role</td><td><?php echo $_SESSION['role']; ?></td><td><span class="badge badge-danger">NO ✗</span></td><td><span class="badge badge-danger">NO ✗</span></td><td><span class="badge badge-danger">None</span></td><td>Change role=admin in DevTools!</td></tr>
      <tr><td>remember_token</td><td><?php echo base64_encode($_SESSION['username'].':password'); ?></td><td><span class="badge badge-danger">NO ✗</span></td><td><span class="badge badge-danger">NO ✗</span></td><td><span class="badge badge-danger">None</span></td><td>Base64 encoded credentials!</td></tr>
      <tr><td>PHPSESSID</td><td><?php echo session_id(); ?></td><td><span class="badge badge-success">YES ✓</span></td><td><span class="badge badge-danger">NO ✗</span></td><td><span class="badge badge-danger">None</span></td><td>No Secure flag in HTTP</td></tr>
    </tbody>
  </table>
</div>
<div class="hint-box hint-danger"><div class="hint-title">⚡ Cookie Attack Vectors</div>
1. Open DevTools → Application → Cookies<br>
2. Change <code>role=user</code> to <code>role=admin</code><br>
3. Refresh page — privilege escalation!<br>
4. Decode remember_token: <code>atob('<?php echo base64_encode($_SESSION['username'].':password'); ?>')</code>
</div>
</div>
<?php include '../includes/footer.php'; ?>
