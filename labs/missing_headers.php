<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Missing Headers';
include '../includes/header.php';
// Intentionally NO security headers
$headers = [
    'Content-Security-Policy' => ['value'=>null,'status'=>false,'impact'=>'XSS attacks possible'],
    'X-Frame-Options' => ['value'=>null,'status'=>false,'impact'=>'Clickjacking possible'],
    'Strict-Transport-Security' => ['value'=>null,'status'=>false,'impact'=>'SSL stripping possible'],
    'X-Content-Type-Options' => ['value'=>null,'status'=>false,'impact'=>'MIME sniffing possible'],
    'Referrer-Policy' => ['value'=>null,'status'=>false,'impact'=>'URL leakage'],
    'Permissions-Policy' => ['value'=>null,'status'=>false,'impact'=>'Feature abuse'],
    'X-XSS-Protection' => ['value'=>'0','status'=>false,'impact'=>'XSS filter disabled'],
    'Server' => ['value'=>'Apache/2.4.41','status'=>false,'impact'=>'Server version disclosed'],
];
?>
<div class="container">
<div class="page-title">🔒 Missing Security Headers</div>
<div class="page-desc">ID: http-01 | MEDIUM — This page has NO security headers set!</div>
<div class="card">
  <div class="card-title">📋 Security Header Analysis</div>
  <div class="alert alert-warn">Run: <code>curl -I http://localhost/vulnapp/labs/missing_headers.php</code> to see missing headers</div>
  <table>
    <thead><tr><th>Header</th><th>Value</th><th>Status</th><th>Impact</th></tr></thead>
    <tbody>
    <?php foreach($headers as $h=>$d): ?>
    <tr>
      <td><code><?php echo $h; ?></code></td>
      <td style="font-size:11px;"><?php echo $d['value']??'NOT SET'; ?></td>
      <td><span class="badge badge-<?php echo $d['status']?'success':'danger'; ?>"><?php echo $d['status']?'PRESENT':'MISSING'; ?></span></td>
      <td style="font-size:11px;color:var(--danger);"><?php echo $d['impact']; ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="hint-box hint-tip"><div class="hint-title">🔧 Tools to Check Headers</div>
<code>curl -I http://localhost/vulnapp/</code><br>
<code>nikto -h http://localhost/vulnapp/</code><br>
securityheaders.com — Online scanner<br>
Burp Suite — Passive scanner flags missing headers
</div>
</div>
<?php include '../includes/footer.php'; ?>
