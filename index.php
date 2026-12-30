<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once 'includes/db.php';
$page_title = 'Home';
include 'includes/header.php';

$labs = [
    ['cat'=>'SQL Injection','id'=>'sqli','items'=>[
        ['id'=>'sqli-01','name'=>'SQL Injection — GET (Login Bypass)','sev'=>'critical','url'=>'labs/sqli_get.php'],
        ['id'=>'sqli-02','name'=>'SQL Injection — POST (Search)','sev'=>'critical','url'=>'labs/sqli_post.php'],
        ['id'=>'sqli-03','name'=>'SQL Injection — Blind Boolean','sev'=>'critical','url'=>'labs/sqli_blind.php'],
        ['id'=>'sqli-04','name'=>'SQL Injection — Time Based','sev'=>'critical','url'=>'labs/sqli_time.php'],
        ['id'=>'sqli-05','name'=>'SQL Injection — UNION Based','sev'=>'critical','url'=>'labs/sqli_union.php'],
        ['id'=>'sqli-06','name'=>'SQL Injection — Error Based','sev'=>'critical','url'=>'labs/sqli_error.php'],
    ]],
    ['cat'=>'Cross-Site Scripting','id'=>'xss','items'=>[
        ['id'=>'xss-01','name'=>'XSS — Reflected (GET)','sev'=>'high','url'=>'labs/xss_reflected.php'],
        ['id'=>'xss-02','name'=>'XSS — Reflected (POST)','sev'=>'high','url'=>'labs/xss_reflected_post.php'],
        ['id'=>'xss-03','name'=>'XSS — Stored (Blog Comments)','sev'=>'critical','url'=>'labs/xss_stored.php'],
        ['id'=>'xss-04','name'=>'XSS — DOM Based','sev'=>'high','url'=>'labs/xss_dom.php'],
        ['id'=>'xss-05','name'=>'XSS — Filter Bypass','sev'=>'high','url'=>'labs/xss_bypass.php'],
    ]],
    ['cat'=>'File Inclusion','id'=>'fi','items'=>[
        ['id'=>'fi-01','name'=>'Local File Inclusion (LFI)','sev'=>'critical','url'=>'labs/lfi.php'],
        ['id'=>'fi-02','name'=>'Remote File Inclusion (RFI)','sev'=>'critical','url'=>'labs/rfi.php'],
        ['id'=>'fi-03','name'=>'LFI — Path Traversal','sev'=>'critical','url'=>'labs/lfi_traversal.php'],
        ['id'=>'fi-04','name'=>'LFI — PHP Wrappers','sev'=>'critical','url'=>'labs/lfi_wrappers.php'],
    ]],
    ['cat'=>'Command Injection','id'=>'cmdi','items'=>[
        ['id'=>'cmdi-01','name'=>'Command Injection — GET','sev'=>'critical','url'=>'labs/cmdi_get.php'],
        ['id'=>'cmdi-02','name'=>'Command Injection — POST','sev'=>'critical','url'=>'labs/cmdi_post.php'],
        ['id'=>'cmdi-03','name'=>'Blind Command Injection','sev'=>'critical','url'=>'labs/cmdi_blind.php'],
    ]],
    ['cat'=>'CSRF','id'=>'csrf','items'=>[
        ['id'=>'csrf-01','name'=>'CSRF — Change Password','sev'=>'high','url'=>'labs/csrf_change_pass.php'],
        ['id'=>'csrf-02','name'=>'CSRF — Change Email','sev'=>'high','url'=>'labs/csrf_change_email.php'],
        ['id'=>'csrf-03','name'=>'CSRF — Transfer Funds','sev'=>'critical','url'=>'labs/csrf_transfer.php'],
    ]],
    ['cat'=>'IDOR / Broken Access Control','id'=>'idor','items'=>[
        ['id'=>'idor-01','name'=>'IDOR — User Profile Access','sev'=>'critical','url'=>'labs/idor_profile.php'],
        ['id'=>'idor-02','name'=>'IDOR — Private Messages','sev'=>'critical','url'=>'labs/idor_messages.php'],
        ['id'=>'idor-03','name'=>'IDOR — File Download','sev'=>'high','url'=>'labs/idor_files.php'],
        ['id'=>'idor-04','name'=>'Forced Browsing — Admin Panel','sev'=>'critical','url'=>'labs/forced_browse.php'],
    ]],
    ['cat'=>'Authentication','id'=>'auth','items'=>[
        ['id'=>'auth-01','name'=>'User Enumeration','sev'=>'medium','url'=>'labs/auth_enum.php'],
        ['id'=>'auth-02','name'=>'Broken Authentication — Weak Session','sev'=>'high','url'=>'labs/auth_weak_session.php'],
        ['id'=>'auth-03','name'=>'Password Reset Flaw','sev'=>'high','url'=>'labs/auth_reset.php'],
        ['id'=>'auth-04','name'=>'Default Credentials','sev'=>'high','url'=>'labs/auth_default_creds.php'],
        ['id'=>'auth-05','name'=>'Brute Force Login (No Lockout)','sev'=>'high','url'=>'labs/auth_bruteforce.php'],
    ]],
    ['cat'=>'Session Management','id'=>'sess','items'=>[
        ['id'=>'sess-01','name'=>'Session Fixation','sev'=>'high','url'=>'labs/session_fixation.php'],
        ['id'=>'sess-02','name'=>'Cookie Misconfiguration','sev'=>'high','url'=>'labs/cookie_flags.php'],
        ['id'=>'sess-03','name'=>'Insecure Direct Session','sev'=>'high','url'=>'labs/session_insecure.php'],
    ]],
    ['cat'=>'File Upload','id'=>'fu','items'=>[
        ['id'=>'fu-01','name'=>'Unrestricted File Upload (PHP Shell)','sev'=>'critical','url'=>'labs/upload_unrestricted.php'],
        ['id'=>'fu-02','name'=>'File Upload — MIME Bypass','sev'=>'critical','url'=>'labs/upload_mime.php'],
        ['id'=>'fu-03','name'=>'File Upload — Double Extension','sev'=>'critical','url'=>'labs/upload_ext.php'],
    ]],
    ['cat'=>'XSS & Injection (Others)','id'=>'inj','items'=>[
        ['id'=>'inj-01','name'=>'HTML Injection','sev'=>'medium','url'=>'labs/html_injection.php'],
        ['id'=>'inj-02','name'=>'LDAP Injection','sev'=>'high','url'=>'labs/ldap_injection.php'],
        ['id'=>'inj-03','name'=>'XPath Injection','sev'=>'high','url'=>'labs/xpath_injection.php'],
        ['id'=>'inj-04','name'=>'CRLF Injection','sev'=>'high','url'=>'labs/crlf_injection.php'],
        ['id'=>'inj-05','name'=>'SSI Injection','sev'=>'high','url'=>'labs/ssi_injection.php'],
        ['id'=>'inj-06','name'=>'HTTP Parameter Pollution','sev'=>'medium','url'=>'labs/hpp.php'],
    ]],
    ['cat'=>'SSRF','id'=>'ssrf','items'=>[
        ['id'=>'ssrf-01','name'=>'SSRF — Basic','sev'=>'critical','url'=>'labs/ssrf_basic.php'],
        ['id'=>'ssrf-02','name'=>'SSRF — Internal Port Scan','sev'=>'critical','url'=>'labs/ssrf_portscan.php'],
    ]],
    ['cat'=>'XXE','id'=>'xxe','items'=>[
        ['id'=>'xxe-01','name'=>'XXE — File Read','sev'=>'critical','url'=>'labs/xxe_read.php'],
        ['id'=>'xxe-02','name'=>'XXE — SSRF via XXE','sev'=>'critical','url'=>'labs/xxe_ssrf.php'],
    ]],
    ['cat'=>'Business Logic','id'=>'bl','items'=>[
        ['id'=>'bl-01','name'=>'Price Manipulation','sev'=>'critical','url'=>'labs/bl_price.php'],
        ['id'=>'bl-02','name'=>'Negative Quantity Purchase','sev'=>'high','url'=>'labs/bl_quantity.php'],
        ['id'=>'bl-03','name'=>'Workflow Bypass','sev'=>'high','url'=>'labs/bl_workflow.php'],
        ['id'=>'bl-04','name'=>'Coupon Code Reuse','sev'=>'medium','url'=>'labs/bl_coupon.php'],
    ]],
    ['cat'=>'Sensitive Data Exposure','id'=>'sde','items'=>[
        ['id'=>'sde-01','name'=>'Sensitive Data in URL','sev'=>'medium','url'=>'labs/sde_url.php'],
        ['id'=>'sde-02','name'=>'Directory Listing Enabled','sev'=>'high','url'=>'labs/dir_listing.php'],
        ['id'=>'sde-03','name'=>'Robots.txt Disclosure','sev'=>'low','url'=>'robots.txt'],
        ['id'=>'sde-04','name'=>'Backup File Exposure','sev'=>'high','url'=>'labs/backup_files.php'],
    ]],
    ['cat'=>'HTTP Misconfiguration','id'=>'http','items'=>[
        ['id'=>'http-01','name'=>'Missing Security Headers','sev'=>'medium','url'=>'labs/missing_headers.php'],
        ['id'=>'http-02','name'=>'HTTP Methods (TRACE/PUT/DELETE)','sev'=>'high','url'=>'labs/http_methods.php'],
        ['id'=>'http-03','name'=>'CORS Misconfiguration','sev'=>'high','url'=>'labs/cors_misconfig.php'],
        ['id'=>'http-04','name'=>'Clickjacking (No X-Frame-Options)','sev'=>'medium','url'=>'labs/clickjacking.php'],
    ]],
];

$sev_colors = ['critical'=>'danger','high'=>'warn','medium'=>'info','low'=>'success'];
?>

<div class="container">
  <div class="page-title">🐛 VulnApp — Lab Index</div>
  <div class="page-desc">Deliberately Vulnerable Web Application — <?php echo count(array_merge(...array_column($labs,'items'))); ?> vulnerabilities across <?php echo count($labs); ?> categories</div>

  <div class="alert alert-warn">
    ⚠️ <b>Warning:</b> This application is intentionally vulnerable. Use only in a controlled environment. Attack using Burp Suite, sqlmap, nmap from outside on <b>http://localhost/vulnapp/</b>
  </div>

  <?php foreach($labs as $cat): ?>
  <div class="card" style="margin-bottom:14px;">
    <div class="card-header">
      <span class="card-title">🔴 <?php echo $cat['cat']; ?></span>
      <span class="badge badge-info"><?php echo count($cat['items']); ?> labs</span>
    </div>
    <div class="lab-grid" style="margin-bottom:0;">
    <?php foreach($cat['items'] as $lab): 
      $sev = $lab['sev'];
      $col = $sev_colors[$sev] ?? 'info';
    ?>
      <div class="lab-card <?php echo $sev; ?>" onclick="location.href='/vulnapp/<?php echo $lab['url']; ?>'">
        <div class="lab-id"><?php echo $lab['id']; ?></div>
        <div class="lab-title"><?php echo $lab['name']; ?></div>
        <div class="lab-footer">
          <span class="badge badge-<?php echo $col; ?>"><?php echo strtoupper($sev); ?></span>
          <span style="margin-left:auto;font-size:11px;color:var(--text3);">Open Lab →</span>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
