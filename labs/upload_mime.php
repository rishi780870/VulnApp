<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'Upload MIME Bypass';
include '../includes/header.php';
$msg='';
$upload_dir='../uploads/';
if(!is_dir($upload_dir)) mkdir($upload_dir,0777,true);
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['file'])){
    $file=$_FILES['file'];
    $filename=$file['name'];
    // Only checks MIME type - bypassable with Burp!
    $allowed_mime=['image/jpeg','image/png','image/gif'];
    if(in_array($file['type'],$allowed_mime)){
        move_uploaded_file($file['tmp_name'],$upload_dir.$filename);
        $msg="✅ Uploaded (MIME check passed): /vulnapp/uploads/$filename";
        siem_log($conn,'CRITICAL','UPLOAD_MIME',"MIME bypass upload: $filename (MIME: {$file['type']})",$filename);
    } else {
        $msg="❌ Only images allowed! (MIME: {$file['type']})";
    }
}
?>
<div class="container">
<div class="page-title">📤 File Upload — MIME Type Bypass</div>
<div class="page-desc">ID: fu-02 | CRITICAL — Only checks Content-Type header (bypassable in Burp!)</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">🖼️ Image Upload</div>
  <?php if($msg): ?><div class="alert alert-warn">⚠️ <?php echo $msg; ?></div><?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    <div class="form-group"><label>Upload Image</label><input type="file" name="file" style="padding:4px;"></div>
    <button type="submit" class="btn btn-danger">Upload</button>
  </form>
</div>
<div class="card">
  <div class="card-title">💡 MIME Bypass with Burp</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Bypass Steps</div>
  1. Upload shell.php normally → blocked<br>
  2. Intercept in Burp Proxy<br>
  3. Change <code>Content-Type: application/x-php</code><br>
  4. To: <code>Content-Type: image/jpeg</code><br>
  5. Forward → Upload succeeds!<br>
  6. Access shell at /vulnapp/uploads/shell.php
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
