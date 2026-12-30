<!DOCTYPE html>
<html lang="en" data-theme="<?php echo isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'dark'; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VulnApp — <?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Web Security Lab'; ?></title>
<link rel="stylesheet" href="/vulnapp/css/style.css">
</head>
<body>
<nav class="navbar">
  <div class="nav-brand">
    <span class="nav-logo">🐛</span>
    <span class="nav-title">VulnApp</span>
    <span class="nav-sub">Deliberately Vulnerable Web Application</span>
  </div>
  <div class="nav-links">
    <?php if(isset($_SESSION['user_id'])): ?>
    <a href="/vulnapp/index.php">🏠 Home</a>
    <a href="/vulnapp/labs/index.php">🧪 Labs</a>
    <a href="/vulnapp/blog.php">📝 Blog</a>
    <a href="/vulnapp/products.php">🛒 Shop</a>
    <a href="/vulnapp/profile.php">👤 Profile</a>
    <?php if($_SESSION['role'] === 'admin'): ?>
    <a href="/vulnapp/admin/">⚙️ Admin</a>
    <?php endif; ?>
    <a href="/vulnapp/about.php">ℹ️ About</a>
    <a href="/vulnapp/logout.php" class="btn-logout">🚪 Logout</a>
    <?php else: ?>
    <a href="/vulnapp/login.php">🔐 Login</a>
    <a href="/vulnapp/register.php">📝 Register</a>
    <a href="/vulnapp/about.php">ℹ️ About</a>
    <?php endif; ?>
    <button onclick="toggleTheme()" class="theme-btn" id="theme-btn">🌙</button>
  </div>
</nav>
<?php if(isset($_SESSION['user_id'])): ?>
<div class="user-bar">
  <span>👤 Logged in as: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></span>
  <span class="role-tag role-<?php echo $_SESSION['role']; ?>"><?php echo strtoupper($_SESSION['role']); ?></span>
  <span style="margin-left:auto;font-size:11px;color:#666;">🎯 VulnApp — All vulnerabilities are intentional for learning</span>
</div>
<?php endif; ?>
