<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'XSS Filter Bypass';
include '../includes/header.php';
$input=''; $filtered='';
if(isset($_GET['name'])){
    $input=$_GET['name'];
    // Weak filter - only removes <script> tags
    $filtered=str_ireplace('<script>','',$input);
    $filtered=str_ireplace('</script>','',$filtered);
    siem_log($conn,'ALERT','XSS_BYPASS',"XSS bypass attempt: $input",$input);
}
?>
<div class="container">
<div class="page-title">🔓 XSS — Filter Bypass</div>
<div class="page-desc">ID: xss-05 | HIGH — Weak filter that only blocks &lt;script&gt; tags</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🧪 Test Filter Bypass</div>
  <form method="GET">
    <div class="form-group"><label>Input (filter removes &lt;script&gt; only)</label><input type="text" name="name" value="<?php echo htmlspecialchars($input); ?>" placeholder="Try to bypass filter"></div>
    <button type="submit" class="btn btn-danger">Test</button>
  </form>
  <?php if($filtered): ?>
  <div class="terminal" style="margin-top:10px;">Filtered: <?php echo htmlspecialchars($filtered); ?></div>
  <div style="margin-top:8px;padding:12px;background:var(--bg3);border-radius:6px;">Output: <?php echo $filtered; ?></div>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 Bypass Techniques</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Bypasses</div>
  <code>&lt;img src=x onerror=alert(1)&gt;</code> (no script tag!)<br>
  <code>&lt;svg onload=alert(1)&gt;</code><br>
  <code>&lt;SCRIPT&gt;alert(1)&lt;/SCRIPT&gt;</code> (case variation)<br>
  <code>&lt;scr&lt;script&gt;ipt&gt;alert(1)&lt;/script&gt;</code> (nested)<br>
  <code>&lt;details open ontoggle=alert(1)&gt;</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
