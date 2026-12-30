<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Path Traversal';
include '../includes/header.php';
$content='';
if(isset($_GET['file'])){
    $file=$_GET['file'];
    // Weak protection - only removes ../  but bypassable
    $file_clean = str_replace('../', '', $file);
    $path = '../pages/' . $file_clean;
    if(@file_exists($path)) $content=file_get_contents($path);
    else $content="File not found: $path";
    siem_log($conn,'CRITICAL','PATH_TRAVERSAL',"Traversal attempt: $file",$file);
}
?>
<div class="container">
<div class="page-title">📂 LFI — Path Traversal</div>
<div class="page-desc">ID: fi-03 | CRITICAL — Weak filter removes ../ but bypassable</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">📄 Page Viewer (with weak filter)</div>
  <form method="GET">
    <div class="form-group"><label>Page Name</label><input type="text" name="file" value="<?php echo htmlspecialchars($_GET['file']??'about'); ?>" placeholder="about, contact..."></div>
    <button type="submit" class="btn btn-danger">View Page</button>
  </form>
  <?php if($content): ?><div class="terminal" style="margin-top:10px;"><?php echo htmlspecialchars($content); ?></div><?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 Filter Bypass</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Bypass ../ filter</div>
  Double encode: <code>..%2F..%2F..%2Fetc%2Fpasswd</code><br>
  Nested: <code>....//....//etc/passwd</code><br>
  URL encode: <code>%2e%2e%2f%2e%2e%2f%2e%2e%2fetc%2fpasswd</code><br>
  Mix: <code>..././..././..././etc/passwd</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
