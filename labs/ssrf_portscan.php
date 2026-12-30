<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'SSRF Port Scan';
include '../includes/header.php';
$results=[];
if(isset($_GET['scan']) && $_GET['scan']==='1'){
    $ports=[21,22,23,25,80,443,3306,3389,5432,6379,8080,8443,27017];
    foreach($ports as $port){
        $start=microtime(true);
        $conn2=@fsockopen('127.0.0.1',$port,$errno,$errstr,0.3);
        $time=round((microtime(true)-$start)*1000);
        $open=$conn2!==false;
        if($conn2) fclose($conn2);
        $results[]=[ 'port'=>$port,'open'=>$open,'time'=>$time,'service'=>[21=>'FTP',22=>'SSH',23=>'Telnet',25=>'SMTP',80=>'HTTP',443=>'HTTPS',3306=>'MySQL',3389=>'RDP',5432=>'PostgreSQL',6379=>'Redis',8080=>'HTTP-Alt',8443=>'HTTPS-Alt',27017=>'MongoDB'][$port]??'Unknown' ];
    }
    siem_log($conn,'CRITICAL','SSRF_PORTSCAN',"SSRF port scan on localhost",'');
}
?>
<div class="container">
<div class="page-title">🌐 SSRF — Internal Port Scanner</div>
<div class="page-desc">ID: ssrf-02 | CRITICAL — Use SSRF to scan internal network ports</div>
<div class="card">
  <div class="card-title">🔍 Internal Port Scanner (via SSRF)</div>
  <a href="?scan=1" class="btn btn-danger">🔍 Scan localhost Ports</a>
  <?php if(count($results)>0): ?>
  <table style="margin-top:12px;">
    <thead><tr><th>Port</th><th>Service</th><th>Status</th><th>Response Time</th></tr></thead>
    <tbody>
    <?php foreach($results as $r): ?>
    <tr>
      <td><?php echo $r['port']; ?></td>
      <td><?php echo $r['service']; ?></td>
      <td><span class="badge badge-<?php echo $r['open']?'success':'danger'; ?>"><?php echo $r['open']?'OPEN':'CLOSED'; ?></span></td>
      <td><?php echo $r['time']; ?>ms</td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="flag-box">🎉 FLAG: Internal port scan via SSRF completed!</div>
  <?php endif; ?>
</div>
</div>
<?php include '../includes/footer.php'; ?>
