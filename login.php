<?php
session_start();
if (isset($_SESSION['user_id'])) { header('Location: /vulnapp/index.php'); exit; }
require_once 'includes/db.php';

$error = '';
$debug_query = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // INTENTIONALLY VULNERABLE TO SQL INJECTION - NO SANITIZATION
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $debug_query = $query;

    siem_log($conn, 'INFO', 'LOGIN_ATTEMPT', "Login attempt for: $username", $query);

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];

        siem_log($conn, 'SUCCESS', 'LOGIN_SUCCESS', "User logged in: {$user['username']} (role: {$user['role']})", '');
        header('Location: /vulnapp/index.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
        siem_log($conn, 'WARN', 'LOGIN_FAILED', "Failed login for: $username", $query);
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'dark'; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>VulnApp — Login</title>
<link rel="stylesheet" href="/vulnapp/css/style.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-box">
    <div class="login-logo">
      <div class="bug">🐛</div>
      <h1>VulnApp</h1>
      <p>Deliberately Vulnerable Web Application</p>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">
      </div>
      <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;padding:10px;">🔐 Login</button>
    </form>

    <div style="margin-top:14px;padding:10px;background:var(--bg3);border-radius:6px;font-size:11px;color:var(--text2);">
      <b style="color:var(--warn);">⚠️ Hint:</b> This login is vulnerable to SQL Injection!<br>
      Try: <code>admin' --</code> or <code>' OR '1'='1' --</code>
    </div>

    <?php if ($debug_query): ?>
    <div class="terminal" style="margin-top:10px;font-size:11px;">
      <span style="color:#f85149;">DEBUG SQL:</span> <?php echo htmlspecialchars($debug_query); ?>
    </div>
    <?php endif; ?>

    <div style="margin-top:14px;text-align:center;font-size:12px;color:var(--text3);">
      Don't have an account? <a href="/vulnapp/register.php">Register</a>
    </div>
    <div style="margin-top:8px;text-align:center;">
      <button onclick="toggleTheme()" class="btn btn-ghost btn-sm">Toggle Theme</button>
    </div>
  </div>
</div>
<script src="/vulnapp/js/main.js"></script>
</body>
</html>
