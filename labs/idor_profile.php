<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'IDOR Profile';
include '../includes/header.php';
$user_data=null;
if(isset($_GET['id'])){
    $id=(int)$_GET['id'];
    // VULNERABLE: No authorization check - any user can see any profile
    $res=mysqli_query($conn,"SELECT id,username,email,role,secret,created_at FROM users WHERE id=$id");
    $user_data=mysqli_fetch_assoc($res);
    siem_log($conn,'CRITICAL','IDOR_PROFILE',"IDOR: user {$_SESSION['username']} accessed profile id=$id",'');
}
$all=mysqli_query($conn,"SELECT id,username FROM users");
?>
<div class="container">
<div class="page-title">🔀 IDOR — User Profile Access</div>
<div class="page-desc">ID: idor-01 | CRITICAL — No authorization check on profile viewing</div>
<div class="grid-2">
<div class="card">
  <div class="card-title">👤 View User Profile</div>
  <p style="font-size:12px;color:var(--text2);margin-bottom:10px;">Your ID: <b style="color:var(--accent);"><?php echo $_SESSION['user_id']; ?></b> — Try accessing other users!</p>
  <form method="GET">
    <div class="form-group"><label>User ID</label><input type="number" name="id" value="<?php echo htmlspecialchars($_GET['id']??$_SESSION['user_id']); ?>"></div>
    <button type="submit" class="btn btn-danger">View Profile</button>
  </form>
  <div style="margin-top:8px;display:flex;gap:6px;flex-wrap:wrap;">
    <?php while($u=mysqli_fetch_assoc($all)): ?>
    <a href="?id=<?php echo $u['id']; ?>" class="btn btn-ghost btn-sm">ID: <?php echo $u['id']; ?> (<?php echo htmlspecialchars($u['username']); ?>)</a>
    <?php endwhile; ?>
  </div>
  <?php if($user_data): ?>
  <div style="margin-top:12px;background:var(--bg3);border-radius:6px;padding:14px;">
    <table><tbody>
    <?php foreach($user_data as $k=>$v): ?>
    <tr><td style="font-weight:700;color:var(--accent);width:100px;"><?php echo $k; ?></td><td><?php echo htmlspecialchars($v??''); ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
  </div>
  <?php if($user_data['id']!=$_SESSION['user_id']): ?>
  <div class="flag-box">🎉 FLAG: You accessed another user's profile via IDOR!</div>
  <?php endif; ?>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-title">💡 IDOR Techniques</div>
  <div class="hint-box hint-danger"><div class="hint-title">⚡ Test Vectors</div>
  Change id=YOUR_ID to id=1,2,3...<br>
  <code>?id=1</code> → Admin profile with secret!<br>
  Burp Intruder: Fuzz ID 1-100<br>
  Parameter pollution: <code>?id=1&id=2</code><br>
  </div>
  <div class="hint-box hint-tip" style="margin-top:8px;"><div class="hint-title">🔧 Burp Intruder</div>
  1. Send request to Intruder<br>
  2. Mark §id§ as payload position<br>
  3. Payload: Numbers 1-20<br>
  4. Start attack → Check responses
  </div>
</div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
