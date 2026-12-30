<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Backup Files';
include '../includes/header.php';
siem_log($conn,'HIGH','BACKUP_FILES',"Backup file enumeration page accessed",'');
?>
<div class="container">
<div class="page-title">📁 Backup File Exposure</div>
<div class="page-desc">ID: sde-04 | HIGH — Sensitive backup files accessible via web</div>
<div class="card">
  <div class="card-title">🔍 Try These URLs Directly</div>
  <div class="alert alert-warn">These files should NOT be web accessible but are due to misconfiguration!</div>
  <table>
    <thead><tr><th>File</th><th>URL</th><th>Contents</th></tr></thead>
    <tbody>
      <tr><td>Database Backup</td><td><a href="/vulnapp/setup.sql" target="_blank">/vulnapp/setup.sql</a></td><td class="sev-critical">SQL schema + credentials!</td></tr>
      <tr><td>Config Backup</td><td><a href="/vulnapp/includes/db.php" target="_blank">/vulnapp/includes/db.php</a></td><td class="sev-critical">DB username + password!</td></tr>
      <tr><td>Upload Dir</td><td><a href="/vulnapp/uploads/" target="_blank">/vulnapp/uploads/</a></td><td class="sev-high">Uploaded files (incl. shells!)</td></tr>
    </tbody>
  </table>
</div>
<div class="hint-box hint-danger"><div class="hint-title">⚡ Find Backup Files with ffuf</div>
<code>ffuf -w /usr/share/seclists/Discovery/Web-Content/raft-medium-files.txt -u http://localhost/vulnapp/FUZZ -mc 200</code><br>
<code>ffuf -w wordlist.txt -u http://localhost/vulnapp/FUZZ.bak -mc 200</code><br>
Extensions: .bak, .old, .zip, .tar.gz, .sql, .php~, .php.bak
</div>
</div>
<?php include '../includes/footer.php'; ?>
