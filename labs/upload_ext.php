<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Upload Extension Bypass';
include '../includes/header.php';
$msg='';
$upload_dir='../uploads/';
if(!is_dir($upload_dir)) mkdir($upload_dir,0777,true);
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['file'])){
    $file=$_FILES['file'];
    $filename=$file['name'];
    $ext=strtolower(pathinfo($filename,PATHINFO_EXTENSION));
    // Blacklist - bypassable!
    $blocked=['php','asp','aspx','jsp'];
    if(in_array($ext,$blocked)){
        $msg="❌ Extension .$ext not allowed!";
    } else {
        move_uploaded_file($file['tmp_name'],$upload_dir.$filename);
        $msg="✅ Uploaded: /vulnapp/uploads/$filename";
        siem_log($conn,'CRITICAL','UPLOAD_EXT',"Extension bypass upload: $filename",$filename);
    }
}
?>
<div class="container">
<div class="page-title">📤 File Upload — Extension Bypass</div>
<div class="page-desc">ID: fu-03 | CRITICAL — Blacklist blocks .php but try alternatives!</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">📤 Upload File</div>
  <?php if($msg): ?><div class="alert alert-warn">⚠️ <?php echo $msg; ?></div><?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    <div class="form-group"><label>File (try .php3, .php5, .phtml, .phar)</label><input type="file" name="file" style="padding:4px;"></div>
    <button type="submit" class="btn btn-danger">Upload</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 Extension Bypasses</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Bypass Extensions</div>
  Try: <code>.php3</code>, <code>.php4</code>, <code>.php5</code><br>
  Try: <code>.phtml</code>, <code>.phar</code>, <code>.php7</code><br>
  Double ext: <code>shell.php.jpg</code> (some configs execute)<br>
  .htaccess upload: <code>AddType application/x-httpd-php .jpg</code>
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
