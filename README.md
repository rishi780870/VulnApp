# 🐛 VulnApp — Deliberately Vulnerable Web Application

> ⚠️ WARNING: This app is INTENTIONALLY VULNERABLE. Run ONLY in a local/lab environment!

## 📋 Setup Instructions

### Requirements
- XAMPP (Windows) — https://www.apachefriends.org/
- PHP 7.4+ and MySQL

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install with default settings
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Setup VulnApp
1. Extract/copy `vulnapp` folder to: `C:\xampp\htdocs\vulnapp\`
2. Open browser: `http://localhost/phpmyadmin`
3. Click "New" → Create database named `vulnapp`
4. Click on `vulnapp` database → Import tab
5. Choose `setup.sql` file → Click Go

### Step 3: Run
- Open: `http://localhost/vulnapp/`
- Login: `admin / admin123`

### Step 4: Setup for Real Attacks

#### Burp Suite
1. Open Burp Suite → Proxy → Options → Port 8080
2. Browser → Settings → Proxy → 127.0.0.1:8080
3. Install Burp CA cert: http://burp → Download CA
4. Now all traffic goes through Burp!

#### sqlmap
```bash
# Basic SQLi scan
sqlmap -u "http://localhost/vulnapp/labs/sqli_get.php?id=1" --dbs --batch

# Dump users table
sqlmap -u "http://localhost/vulnapp/labs/sqli_get.php?id=1" -D vulnapp -T users --dump --batch

# POST request
sqlmap -u "http://localhost/vulnapp/labs/sqli_post.php" --data="search=test" --dbs --batch

# From Burp saved request
sqlmap -r request.txt --dump --batch
```

#### nmap
```bash
# Scan localhost
nmap -sV -sC localhost

# Aggressive scan
nmap -A -p- localhost
```

#### ffuf (Directory Discovery)
```bash
ffuf -w /path/to/wordlist.txt -u http://localhost/vulnapp/FUZZ
ffuf -w wordlist.txt -u http://localhost/vulnapp/labs/FUZZ.php -mc 200
```

#### commix (Command Injection)
```bash
commix --url="http://localhost/vulnapp/labs/cmdi_get.php?ip=INJECT*"
```

## 🧪 Lab Categories & URLs

| Category | URL | Vulnerabilities |
|----------|-----|-----------------|
| SQL Injection | /vulnapp/labs/sqli_get.php | GET SQLi, UNION, Blind, Time, Error |
| XSS | /vulnapp/labs/xss_reflected.php | Reflected, Stored, DOM, Bypass |
| LFI/RFI | /vulnapp/labs/lfi.php | Path traversal, PHP wrappers |
| Command Injection | /vulnapp/labs/cmdi_get.php | GET, POST, Blind CMDi |
| CSRF | /vulnapp/labs/csrf_change_pass.php | No token, password/email change |
| IDOR | /vulnapp/labs/idor_profile.php | Profile, messages, files |
| File Upload | /vulnapp/labs/upload_unrestricted.php | Shell upload, MIME bypass |
| SSRF | /vulnapp/labs/ssrf_basic.php | Internal access, port scan |
| XXE | /vulnapp/labs/xxe_read.php | File read, SSRF |
| Business Logic | /vulnapp/labs/bl_price.php | Price tamper, negative qty |
| Auth | /vulnapp/labs/auth_enum.php | Enumeration, brute force |
| Session | /vulnapp/labs/session_fixation.php | Fixation, cookie flags |

## 🔑 Default Credentials
- admin / admin123 (Admin role)
- john / password (User)
- jane / jane123 (User)
- test / test (User)
- bee / bug (User)
- guest / guest (Guest)

## 💡 Getting Burp Report
1. Run attacks through Burp Suite
2. Go to Dashboard → Issue activity
3. Right-click → Report selected issues
4. Or: Admin Panel → Export SIEM CSV
