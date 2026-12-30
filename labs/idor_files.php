<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'IDOR Files';
include '../includes/header.php';
// Create fake private files
$fake_files=[
    1=>['name'=>'admin_passwords.txt','content'=>"admin:SuperSecret@123\ndb_password:MyDB@Pass\napi_key:sk-1234567890abcdef"],
    2=>['name'=>'john_private.txt','content'=>"Dear John,\nYour secret PIN is: 4829\nFlag: flag{JOHN_PRIVATE_FILE}"],
    3=>['name'=>'jane_confidential.txt','content'=>"Project Budget:\nQ1: ₹5,00,000\nSecret Code: JANE-2024-SECRET"],
];
$content=''; $fname='';
if(isset($_GET['file_id'])){
    $fid=(int)$_GET['file_id'];
    // VULNERABLE: No ownership check
    if(isset($fake_files[$fid])){
        $content=$fake_files[$fid]['content'];
        $fname=$fake_files[$fid]['name'];
        siem_log($conn,'CRITICAL','IDOR_FILE',"IDOR file access: file_id=$fid",'');
    }
}
?>
<div class="container">
<div class="page-title">🔀 IDOR — File Download</div>
<div class="page-desc">ID: idor-03 | HIGH — Download files belonging to other users</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">📁 My Files</div>
  <p style="font-size:12px;color:var(--text2);margin-bottom:10px;">You are user ID: <b><?php echo $_SESSION['user_id']; ?></b></p>
  <div style="margin-bottom:10px;">
    <a href="?file_id=<?php echo $_SESSION['user_id']; ?>" class="btn btn-ghost btn-sm">Download My File (ID: <?php echo $_SESSION['user_id']; ?>)</a>
  </div>
  <form method="GET">
    <div class="form-group"><label>File ID (try 1, 2, 3)</label><input type="number" name="file_id" value="<?php echo htmlspecialchars($_GET['file_id']??''); ?>"></div>
    <button type="submit" class="btn btn-danger">📥 Download File</button>
  </form>
  <?php if($content): ?>
  <div style="margin-top:10px;"><b><?php echo htmlspecialchars($fname); ?></b></div>
  <div class="terminal" style="margin-top:6px;"><?php echo htmlspecialchars($content); ?></div>
  <?php if(isset($_GET['file_id']) && $_GET['file_id']!=$_SESSION['user_id']): ?>
  <div class="flag-box">🎉 FLAG: You downloaded another user's private file via IDOR!</div>
  <?php endif; ?>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 IDOR File Hints</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Try</div>
  file_id=1 → Admin's password file!<br>
  file_id=2 → John's private file with flag<br>
  file_id=3 → Jane's confidential file<br>
  Burp Intruder: Fuzz file_id 1-50
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
