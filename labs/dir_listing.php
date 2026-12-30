<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Directory Listing';
include '../includes/header.php';
siem_log($conn,'WARN','DIR_LISTING',"Directory listing accessed",'');
$files = array_diff(scandir('../uploads/'), ['.', '..']);
?>
<div class="container">
<div class="page-title">📂 Directory Listing Enabled</div>
<div class="page-desc">ID: sde-02 | HIGH — Server lists directory contents — try /vulnapp/uploads/</div>
<div class="card">
  <div class="card-title">📁 /vulnapp/uploads/ Directory</div>
  <div class="alert alert-danger">Directory listing is ENABLED! Attackers can see all uploaded files!</div>
  <?php if(count($files)>0): ?>
  <table><thead><tr><th>Filename</th><th>Link</th></tr></thead><tbody>
  <?php foreach($files as $f): ?><tr><td><?php echo htmlspecialchars($f); ?></td><td><a href="/vulnapp/uploads/<?php echo urlencode($f); ?>" target="_blank">Open</a></td></tr><?php endforeach; ?>
  </tbody></table>
  <?php else: ?><div class="alert alert-info">No files uploaded yet. Use File Upload labs to upload files!</div><?php endif; ?>
</div>
<div class="hint-box hint-danger"><div class="hint-title">⚡ Directory Listing Impact</div>
See all uploaded files including PHP shells!<br>
<code>http://localhost/vulnapp/uploads/shell.php?cmd=whoami</code><br>
Fix: Add <code>Options -Indexes</code> to .htaccess
</div>
</div>
<?php include '../includes/footer.php'; ?>
