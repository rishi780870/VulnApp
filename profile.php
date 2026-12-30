<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once 'includes/db.php';
$page_title = 'Profile';
include 'includes/header.php';
$msg='';
// IDOR - show any user's profile via id param
$id = isset($_GET['id']) ? (int)$_GET['id'] : $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$profile = mysqli_fetch_assoc($res);
if(!$profile){ echo '<div class="container"><div class="alert alert-danger">User not found!</div></div>'; include 'includes/footer.php'; exit; }
if($id !== $_SESSION['user_id']) {
    siem_log($conn,'CRITICAL','IDOR_PROFILE',"Profile IDOR: {$_SESSION['username']} viewed profile of id=$id",'');
}
if($_SERVER['REQUEST_METHOD']==='POST' && $id===$_SESSION['user_id']){
    $bio = $_POST['bio']??'';
    $website = $_POST['website']??'';
    // Stored XSS in bio/website - no sanitization
    mysqli_query($conn,"UPDATE users SET email='{$_POST['email']}' WHERE id=$id");
    siem_log($conn,'INFO','PROFILE_UPDATE',"Profile updated: {$_SESSION['username']}",'');
    $msg='Profile updated!';
    $res=mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
    $profile=mysqli_fetch_assoc($res);
}
?>
<div class="container">
<div class="page-title">👤 User Profile</div>
<?php if($id !== $_SESSION['user_id']): ?>
<div class="alert alert-danger">⚠️ flag{IDOR_PROFILE} — Viewing profile of user ID: <?php echo $id; ?> (not your own!)</div>
<?php endif; ?>
<?php if($msg): ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
<div class="grid-2">
<div class="card">
  <div class="card-title">👤 <?php echo htmlspecialchars($profile['username']); ?></div>
  <table>
    <tr><td style="font-weight:700;width:100px;">ID</td><td><?php echo $profile['id']; ?></td></tr>
    <tr><td style="font-weight:700;">Username</td><td><?php echo htmlspecialchars($profile['username']); ?></td></tr>
    <tr><td style="font-weight:700;">Email</td><td><?php echo htmlspecialchars($profile['email']); ?></td></tr>
    <tr><td style="font-weight:700;">Role</td><td><span class="badge badge-<?php echo $profile['role']==='admin'?'danger':'info'; ?>"><?php echo $profile['role']; ?></span></td></tr>
    <tr><td style="font-weight:700;">Secret</td><td style="color:var(--success);font-family:monospace;"><?php echo htmlspecialchars($profile['secret']); ?></td></tr>
    <tr><td style="font-weight:700;">Password</td><td style="color:var(--danger);font-family:monospace;"><?php echo htmlspecialchars($profile['password']); ?></td></tr>
    <tr><td style="font-weight:700;">Joined</td><td><?php echo $profile['created_at']; ?></td></tr>
  </table>
  <?php if($id===$_SESSION['user_id']): ?>
  <form method="POST" style="margin-top:14px;">
    <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($profile['email']); ?>"></div>
    <button type="submit" class="btn btn-primary">Update Profile</button>
  </form>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-title">🔗 View Other Profiles (IDOR)</div>
  <?php
  $all=mysqli_query($conn,"SELECT id,username,role FROM users");
  while($u=mysqli_fetch_assoc($all)):
  ?><a href="?id=<?php echo $u['id']; ?>" class="btn btn-ghost btn-sm" style="margin:3px;"><?php echo htmlspecialchars($u['username']); ?> (<?php echo $u['role']; ?>)</a><?php endwhile; ?>
  <div class="hint-box hint-danger" style="margin-top:10px;"><div class="hint-title">⚡ IDOR Here</div>
  Click any user above to see their full profile including password and secret flag!
  </div>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
