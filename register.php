<?php
session_start();
require_once 'includes/db.php';
$page_title = 'Register';
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';

    // VULNERABLE: No input sanitization, plain text password
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = 'Username already exists!';
    } else {
        // Plain text password storage - intentionally vulnerable
        mysqli_query($conn, "INSERT INTO users (username, password, email, role) VALUES ('$username','$password','$email','user')");
        siem_log($conn, 'INFO', 'REGISTER', "New user registered: $username", '');
        $success = "Account created! <a href='/vulnapp/login.php'>Login here</a>";
    }
}
include 'includes/header.php';
?>
<div class="container" style="max-width:500px;">
  <div class="card" style="margin-top:40px;">
    <h2 style="margin-bottom:16px;">📝 Create Account</h2>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group"><label>Username</label><input type="text" name="username" required placeholder="Choose username"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required placeholder="Choose password"></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" placeholder="your@email.com"></div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Register</button>
    </form>
    <div class="hint-box hint-warn" style="margin-top:12px;">
      <div class="hint-title">⚠️ Vulnerabilities Here</div>
      No password hashing (stored as plain text)<br>
      SQL Injection in username/email fields<br>
      No email verification<br>
      No CSRF protection
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
