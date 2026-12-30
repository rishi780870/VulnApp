<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /vulnapp/login.php'); exit; }
require_once '../includes/db.php';
$page_title = 'All Labs';
include '../includes/header.php';

$labs = [
  ['cat'=>'💉 SQL Injection','color'=>'danger','items'=>[
    ['id'=>'sqli-01','name'=>'SQLi — GET (Login Bypass)','sev'=>'critical','file'=>'sqli_get.php','desc'=>'Inject SQL via GET parameter, dump users table'],
    ['id'=>'sqli-02','name'=>'SQLi — POST (Search)','sev'=>'critical','file'=>'sqli_post.php','desc'=>'POST parameter vulnerable to SQL injection'],
    ['id'=>'sqli-03','name'=>'SQLi — Blind Boolean','sev'=>'critical','file'=>'sqli_blind.php','desc'=>'Infer data from true/false responses'],
    ['id'=>'sqli-04','name'=>'SQLi — Time Based','sev'=>'critical','file'=>'sqli_time.php','desc'=>'Extract data using SLEEP() delays'],
    ['id'=>'sqli-05','name'=>'SQLi — UNION Based','sev'=>'critical','file'=>'sqli_union.php','desc'=>'UNION SELECT to extract data from other tables'],
    ['id'=>'sqli-06','name'=>'SQLi — Error Based','sev'=>'critical','file'=>'sqli_error.php','desc'=>'Extract data through MySQL error messages'],
  ]],
  ['cat'=>'🔥 Cross-Site Scripting (XSS)','color'=>'warn','items'=>[
    ['id'=>'xss-01','name'=>'XSS — Reflected GET','sev'=>'high','file'=>'xss_reflected.php','desc'=>'Input reflected in response without sanitization'],
    ['id'=>'xss-02','name'=>'XSS — Reflected POST','sev'=>'high','file'=>'xss_reflected_post.php','desc'=>'POST parameter reflected without sanitization'],
    ['id'=>'xss-03','name'=>'XSS — Stored (Comments)','sev'=>'critical','file'=>'xss_stored.php','desc'=>'Payload saved in DB, fires for every visitor'],
    ['id'=>'xss-04','name'=>'XSS — DOM Based','sev'=>'high','file'=>'xss_dom.php','desc'=>'JavaScript reads URL hash and writes to DOM unsafely'],
    ['id'=>'xss-05','name'=>'XSS — Filter Bypass','sev'=>'high','file'=>'xss_bypass.php','desc'=>'Bypass weak script tag filter using alternate payloads'],
  ]],
  ['cat'=>'📂 File Inclusion','color'=>'danger','items'=>[
    ['id'=>'fi-01','name'=>'Local File Inclusion (LFI)','sev'=>'critical','file'=>'lfi.php','desc'=>'Read server files via path traversal'],
    ['id'=>'fi-02','name'=>'Remote File Inclusion (RFI)','sev'=>'critical','file'=>'rfi.php','desc'=>'Include remote malicious PHP scripts'],
    ['id'=>'fi-03','name'=>'LFI — Path Traversal','sev'=>'critical','file'=>'lfi_traversal.php','desc'=>'Bypass weak filter using encoded traversal'],
    ['id'=>'fi-04','name'=>'LFI — PHP Wrappers','sev'=>'critical','file'=>'lfi_wrappers.php','desc'=>'Use php:// wrappers to read source code'],
  ]],
  ['cat'=>'💻 Command Injection','color'=>'danger','items'=>[
    ['id'=>'cmdi-01','name'=>'Command Injection — GET','sev'=>'critical','file'=>'cmdi_get.php','desc'=>'OS command injection via ping tool'],
    ['id'=>'cmdi-02','name'=>'Command Injection — POST','sev'=>'critical','file'=>'cmdi_post.php','desc'=>'Inject commands via DNS lookup tool'],
    ['id'=>'cmdi-03','name'=>'Blind Command Injection','sev'=>'critical','file'=>'cmdi_blind.php','desc'=>'Detect via time delay or OOB techniques'],
  ]],
  ['cat'=>'🔁 CSRF','color'=>'warn','items'=>[
    ['id'=>'csrf-01','name'=>'CSRF — Change Password','sev'=>'high','file'=>'csrf_change_pass.php','desc'=>'No CSRF token on password change'],
    ['id'=>'csrf-02','name'=>'CSRF — Change Email','sev'=>'high','file'=>'csrf_change_email.php','desc'=>'No CSRF token on email change'],
    ['id'=>'csrf-03','name'=>'CSRF — Fund Transfer','sev'=>'critical','file'=>'csrf_transfer.php','desc'=>'Force victim to transfer funds silently'],
  ]],
  ['cat'=>'🔀 IDOR / Broken Access Control','color'=>'danger','items'=>[
    ['id'=>'idor-01','name'=>'IDOR — User Profile','sev'=>'critical','file'=>'idor_profile.php','desc'=>'Access any user profile by changing ID'],
    ['id'=>'idor-02','name'=>'IDOR — Private Messages','sev'=>'critical','file'=>'idor_messages.php','desc'=>'Read other users private messages'],
    ['id'=>'idor-03','name'=>'IDOR — File Download','sev'=>'high','file'=>'idor_files.php','desc'=>'Download files belonging to other users'],
    ['id'=>'idor-04','name'=>'Forced Browsing — Admin','sev'=>'critical','file'=>'forced_browse.php','desc'=>'Access admin panel without admin role'],
  ]],
  ['cat'=>'🔐 Authentication Flaws','color'=>'warn','items'=>[
    ['id'=>'auth-01','name'=>'User Enumeration','sev'=>'medium','file'=>'auth_enum.php','desc'=>'Different errors reveal valid usernames'],
    ['id'=>'auth-02','name'=>'Weak Session Token','sev'=>'high','file'=>'auth_weak_session.php','desc'=>'Predictable session tokens (md5 based)'],
    ['id'=>'auth-03','name'=>'Password Reset Flaw','sev'=>'high','file'=>'auth_reset.php','desc'=>'Weak predictable reset token'],
    ['id'=>'auth-04','name'=>'Default Credentials','sev'=>'high','file'=>'auth_default_creds.php','desc'=>'App uses default username/password combos'],
    ['id'=>'auth-05','name'=>'Brute Force (No Lockout)','sev'=>'high','file'=>'auth_bruteforce.php','desc'=>'No rate limiting or account lockout'],
  ]],
  ['cat'=>'🍪 Session Management','color'=>'warn','items'=>[
    ['id'=>'sess-01','name'=>'Session Fixation','sev'=>'high','file'=>'session_fixation.php','desc'=>'Session ID accepted from URL parameter'],
    ['id'=>'sess-02','name'=>'Cookie Misconfig','sev'=>'high','file'=>'cookie_flags.php','desc'=>'Cookies missing HttpOnly, Secure, SameSite'],
    ['id'=>'sess-03','name'=>'Insecure Session','sev'=>'high','file'=>'session_insecure.php','desc'=>'No timeout, no regeneration after login'],
  ]],
  ['cat'=>'📤 File Upload','color'=>'danger','items'=>[
    ['id'=>'fu-01','name'=>'Unrestricted Upload (Shell)','sev'=>'critical','file'=>'upload_unrestricted.php','desc'=>'Upload PHP shell — no restrictions at all'],
    ['id'=>'fu-02','name'=>'Upload — MIME Bypass','sev'=>'critical','file'=>'upload_mime.php','desc'=>'Bypass MIME type check via Burp Suite'],
    ['id'=>'fu-03','name'=>'Upload — Extension Bypass','sev'=>'critical','file'=>'upload_ext.php','desc'=>'Use .php3, .phtml to bypass blacklist'],
  ]],
  ['cat'=>'🌐 SSRF','color'=>'danger','items'=>[
    ['id'=>'ssrf-01','name'=>'SSRF — Basic','sev'=>'critical','file'=>'ssrf_basic.php','desc'=>'Server fetches any URL — access internal services'],
    ['id'=>'ssrf-02','name'=>'SSRF — Port Scanner','sev'=>'critical','file'=>'ssrf_portscan.php','desc'=>'Scan internal ports via SSRF'],
  ]],
  ['cat'=>'📄 XXE','color'=>'danger','items'=>[
    ['id'=>'xxe-01','name'=>'XXE — File Read','sev'=>'critical','file'=>'xxe_read.php','desc'=>'Read server files via XML external entity'],
    ['id'=>'xxe-02','name'=>'XXE — SSRF via XXE','sev'=>'critical','file'=>'xxe_ssrf.php','desc'=>'Reach internal services through XXE'],
  ]],
  ['cat'=>'🏦 Business Logic','color'=>'warn','items'=>[
    ['id'=>'bl-01','name'=>'Price Manipulation','sev'=>'critical','file'=>'bl_price.php','desc'=>'Change product price via Burp Suite'],
    ['id'=>'bl-02','name'=>'Negative Quantity','sev'=>'high','file'=>'bl_quantity.php','desc'=>'Use negative quantity to get refund'],
    ['id'=>'bl-03','name'=>'Workflow Bypass','sev'=>'high','file'=>'bl_workflow.php','desc'=>'Skip payment step directly to confirmation'],
    ['id'=>'bl-04','name'=>'Coupon Code Reuse','sev'=>'medium','file'=>'bl_coupon.php','desc'=>'Apply same coupon unlimited times'],
  ]],
  ['cat'=>'🧬 Other Injections','color'=>'info','items'=>[
    ['id'=>'inj-01','name'=>'HTML Injection','sev'=>'medium','file'=>'html_injection.php','desc'=>'Inject HTML tags for phishing'],
    ['id'=>'inj-02','name'=>'LDAP Injection','sev'=>'high','file'=>'ldap_injection.php','desc'=>'Bypass LDAP authentication'],
    ['id'=>'inj-03','name'=>'XPath Injection','sev'=>'high','file'=>'xpath_injection.php','desc'=>'Bypass XML-based authentication'],
    ['id'=>'inj-04','name'=>'CRLF Injection','sev'=>'high','file'=>'crlf_injection.php','desc'=>'Inject headers via CR LF characters'],
    ['id'=>'inj-05','name'=>'SSI Injection','sev'=>'high','file'=>'ssi_injection.php','desc'=>'Server-Side Include directive injection'],
    ['id'=>'inj-06','name'=>'HTTP Parameter Pollution','sev'=>'medium','file'=>'hpp.php','desc'=>'Duplicate params to bypass validation'],
  ]],
  ['cat'=>'🔒 HTTP Misconfig','color'=>'info','items'=>[
    ['id'=>'http-01','name'=>'Missing Security Headers','sev'=>'medium','file'=>'missing_headers.php','desc'=>'No CSP, HSTS, X-Frame-Options etc.'],
    ['id'=>'http-02','name'=>'HTTP Methods (TRACE/PUT)','sev'=>'high','file'=>'http_methods.php','desc'=>'Dangerous HTTP methods enabled'],
    ['id'=>'http-03','name'=>'CORS Misconfiguration','sev'=>'high','file'=>'cors_misconfig.php','desc'=>'Any origin allowed with credentials'],
    ['id'=>'http-04','name'=>'Clickjacking','sev'=>'medium','file'=>'clickjacking.php','desc'=>'No X-Frame-Options — can be framed'],
  ]],
  ['cat'=>'📁 Sensitive Data Exposure','color'=>'info','items'=>[
    ['id'=>'sde-01','name'=>'Sensitive Data in URL','sev'=>'medium','file'=>'sde_url.php','desc'=>'Credentials/tokens exposed in URL'],
    ['id'=>'sde-02','name'=>'Directory Listing','sev'=>'high','file'=>'dir_listing.php','desc'=>'Server lists directory contents'],
    ['id'=>'sde-03','name'=>'Robots.txt Disclosure','sev'=>'low','file'=>'../robots.txt','desc'=>'Sensitive paths in robots.txt'],
    ['id'=>'sde-04','name'=>'Backup File Exposure','sev'=>'high','file'=>'backup_files.php','desc'=>'setup.sql and config accessible via web'],
  ]],
];

$sev_badge = ['critical'=>'danger','high'=>'warn','medium'=>'info','low'=>'success'];
$total = array_sum(array_map(fn($c)=>count($c['items']),$labs));
?>

<div class="container">
  <div class="page-title">🧪 All Labs</div>
  <div class="page-desc"><?php echo $total; ?> vulnerability labs across <?php echo count($labs); ?> categories — Click any card to open the lab</div>

  <div class="alert alert-warn" style="margin-bottom:20px;">
    ⚠️ <b>All vulnerabilities are real!</b> Use Burp Suite proxy on 127.0.0.1:8080 to intercept and attack these labs.
  </div>

  <?php foreach($labs as $cat): ?>
  <div style="margin-bottom:28px;">
    <div style="font-size:16px;font-weight:800;margin-bottom:12px;padding-bottom:8px;border-bottom:2px solid var(--border);color:var(--<?php echo $cat['color']; ?>);">
      <?php echo $cat['cat']; ?>
      <span style="font-size:12px;font-weight:400;color:var(--text3);margin-left:8px;"><?php echo count($cat['items']); ?> labs</span>
    </div>
    <div class="lab-grid">
    <?php foreach($cat['items'] as $lab):
      $sev = $lab['sev'];
      $col = $sev_badge[$sev] ?? 'info';
    ?>
      <div class="lab-card <?php echo $sev; ?>" onclick="location.href='/vulnapp/labs/<?php echo $lab['file']; ?>'">
        <div class="lab-id"><?php echo strtoupper($lab['id']); ?></div>
        <div class="lab-title"><?php echo $lab['name']; ?></div>
        <div class="lab-desc"><?php echo $lab['desc']; ?></div>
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

<?php include '../includes/footer.php'; ?>
