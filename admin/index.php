<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
// NO ROLE CHECK - VULNERABLE TO FORCED BROWSING
require_once '../includes/db.php';
$page_title = 'Admin Panel';
include '../includes/header.php';
siem_log($conn,'CRITICAL','ADMIN_ACCESS',"Admin panel accessed by: {$_SESSION['username']} (role: {$_SESSION['role']})",'');
$users_res=mysqli_query($conn,"SELECT * FROM users");
$users=[];
while($r=mysqli_fetch_assoc($users_res)) $users[]=$r;
$logs_res=mysqli_query($conn,"SELECT * FROM siem_logs ORDER BY timestamp DESC LIMIT 100");
$logs=[];
while($r=mysqli_fetch_assoc($logs_res)) $logs[]=$r;
if(isset($_GET['export']) && $_GET['export']==='csv'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="siem_logs_'.date('Y-m-d').'.csv"');
    echo "ID,Timestamp,Level,Event,Message,IP,Username,Payload,URL\n";
    foreach($logs as $l){
        echo implode(',',array_map(fn($v)=>'"'.str_replace('"','""',(string)$v).'"',[$l['id'],$l['timestamp'],$l['level'],$l['event_type'],$l['message'],$l['ip'],$l['username'],$l['payload'],$l['url']]))."\n";
    }
    exit;
}
?>
<div class="container">
<div class="page-title">⚙️ Admin Panel</div>
<div class="page-desc">System administration — Accessible without admin role check!</div>
<?php if($_SESSION['role']!=='admin'): ?>
<div class="alert alert-danger">🎉 flag{FORCED_BROWSE_ADMIN} — Accessed as: <b><?php echo $_SESSION['role']; ?></b> — NO AUTHORIZATION CHECK!</div>
<?php endif; ?>
<div class="grid-3" style="margin-bottom:16px;">
  <div class="card"><div style="font-size:28px;font-weight:800;color:var(--danger);"><?php echo count($users); ?></div><div style="font-size:12px;color:var(--text2);">Total Users</div></div>
  <div class="card"><div style="font-size:28px;font-weight:800;color:var(--warn);"><?php echo count($logs); ?></div><div style="font-size:12px;color:var(--text2);">SIEM Events</div></div>
  <div class="card"><div style="font-size:28px;font-weight:800;color:var(--success);"><?php echo phpversion(); ?></div><div style="font-size:12px;color:var(--text2);">PHP Version</div></div>
</div>
<div class="card">
  <div class="card-header"><span class="card-title">👥 All Users (Passwords Exposed!)</span></div>
  <table>
    <thead><tr><th>ID</th><th>Username</th><th style="color:var(--danger);">Password (Plain!)</th><th>Email</th><th>Role</th><th>Secret Flag</th></tr></thead>
    <tbody>
    <?php foreach($users as $u): ?>
    <tr>
      <td><?php echo $u['id']; ?></td>
      <td><b><?php echo htmlspecialchars($u['username']); ?></b></td>
      <td style="color:var(--danger);font-family:monospace;"><?php echo htmlspecialchars($u['password']); ?></td>
      <td><?php echo htmlspecialchars($u['email']); ?></td>
      <td><span class="badge badge-<?php echo $u['role']==='admin'?'danger':'info'; ?>"><?php echo $u['role']; ?></span></td>
      <td style="font-size:11px;color:var(--success);font-family:monospace;"><?php echo htmlspecialchars($u['secret']); ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="card">
  <div class="card-header">
    <span class="card-title">📋 SIEM Logs (Real Attack Logs)</span>
    <div style="display:flex;gap:8px;">
      <a href="?export=csv" class="btn btn-success btn-sm">⬇️ Export CSV (Burp Report)</a>
    </div>
  </div>
  <div style="max-height:400px;overflow-y:auto;">
  <table>
    <thead><tr><th>Time</th><th>Level</th><th>Event</th><th>Message</th><th>IP</th><th>User</th><th>Payload</th></tr></thead>
    <tbody>
    <?php foreach($logs as $l): ?>
    <tr>
      <td style="font-family:monospace;font-size:10px;white-space:nowrap;"><?php echo substr($l['timestamp'],0,19); ?></td>
      <td><span class="badge badge-<?php echo ['CRITICAL'=>'danger','ALERT'=>'danger','HIGH'=>'danger','WARN'=>'warn','INFO'=>'info','SUCCESS'=>'success'][$l['level']]??'info'; ?>"><?php echo $l['level']; ?></span></td>
      <td style="font-size:11px;white-space:nowrap;"><?php echo htmlspecialchars($l['event_type']); ?></td>
      <td style="font-size:11px;"><?php echo htmlspecialchars(substr($l['message'],0,50)); ?></td>
      <td style="font-family:monospace;font-size:10px;"><?php echo htmlspecialchars($l['ip']); ?></td>
      <td style="font-size:11px;"><?php echo htmlspecialchars($l['username']); ?></td>
      <td style="font-size:10px;font-family:monospace;color:var(--warn);"><?php echo htmlspecialchars(substr($l['payload'],0,30)); ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>
</div>
<?php include '../includes/footer.php'; ?>
