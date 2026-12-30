<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'IDOR Messages';
include '../includes/header.php';
$msgs=[];
if(isset($_GET['user_id'])){
    $uid=(int)$_GET['user_id'];
    // VULNERABLE: No check if uid == session user
    $res=mysqli_query($conn,"SELECT m.*,u.username as from_name FROM messages m JOIN users u ON m.from_user=u.id WHERE m.to_user=$uid OR m.from_user=$uid");
    while($r=mysqli_fetch_assoc($res)) $msgs[]=$r;
    siem_log($conn,'CRITICAL','IDOR_MESSAGES',"IDOR: accessed messages of user_id=$uid",'');
}
?>
<div class="container">
<div class="page-title">🔀 IDOR — Private Messages</div>
<div class="page-desc">ID: idor-02 | CRITICAL — Read other users' private messages</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">💬 View Messages</div>
  <p style="font-size:12px;color:var(--text2);margin-bottom:10px;">Your user_id: <b style="color:var(--accent);"><?php echo $_SESSION['user_id']; ?></b></p>
  <form method="GET">
    <div class="form-group"><label>User ID (whose messages to read)</label><input type="number" name="user_id" value="<?php echo htmlspecialchars($_GET['user_id']??$_SESSION['user_id']); ?>"></div>
    <button type="submit" class="btn btn-danger">📨 Read Messages</button>
  </form>
  <?php if(count($msgs)>0): ?>
  <div style="margin-top:10px;">
  <?php foreach($msgs as $m): ?>
  <div style="border-bottom:1px solid var(--border);padding:8px 0;">
    <div style="font-size:11px;color:var(--text3);">From: User <?php echo $m['from_user']; ?> → To: User <?php echo $m['to_user']; ?> | <?php echo $m['created_at']; ?></div>
    <div style="margin-top:4px;"><?php echo htmlspecialchars($m['message']); ?></div>
  </div>
  <?php endforeach; ?>
  </div>
  <?php if(isset($_GET['user_id']) && $_GET['user_id']!=$_SESSION['user_id']): ?>
  <div class="flag-box">🎉 FLAG: You read another user's private messages via IDOR!</div>
  <?php endif; ?>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 Hint</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Try</div>
  Try user_id=1 to see admin's messages!<br>
  Admin sent sensitive messages to users.<br>
  Burp: Change user_id parameter in request
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
