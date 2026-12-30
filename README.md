<!-- # 🐛 VulnApp — Deliberately Vulnerable Web Application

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
4. Or: Admin Panel → Export SIEM CSV -->

# VulnApp – Vulnerable Web Application for Cybersecurity Learning

VulnApp is a PHP and MySQL-based vulnerable web application designed for learning, practicing, and understanding common web application security vulnerabilities in a controlled environment.

It provides hands-on cybersecurity labs that help students, developers, and security enthusiasts understand how vulnerabilities work, how they can be exploited, and why secure coding practices matter.

> **Disclaimer:** VulnApp intentionally contains security vulnerabilities for educational and authorized security testing purposes. Run it only in a local, isolated environment. Never expose it to the public internet or deploy it on a production server.

## 🎯 Project Objectives

- Understand common web application vulnerabilities.
- Practice ethical hacking in a controlled environment.
- Learn how insecure coding practices create security risks.
- Explore authentication, authorization, and input validation weaknesses.
- Understand security event logging and monitoring concepts.

## 🚀 Features

- Multiple web security vulnerability labs.
- PHP-based web application with MySQL database integration.
- User registration and login functionality.
- User profile and session-related functionality.
- Admin section.
- SIEM-style security event logging.
- Interactive web interface.
- Local deployment using XAMPP.

## 🛡️ Vulnerability Labs

The project includes lab modules covering several common web application security vulnerabilities:

| Category | Vulnerability |
|---|---|
| Injection | SQL Injection |
| Injection | Cross-Site Scripting (XSS) |
| Injection | Command Injection |
| Injection | LDAP Injection |
| Injection | XPath Injection |
| Injection | XML External Entity (XXE) |
| File Handling | Local File Inclusion (LFI) |
| File Handling | Remote File Inclusion (RFI) |
| File Handling | Unrestricted File Upload |
| Access Control | IDOR |
| Access Control | Forced Browsing |
| Access Control | Directory Listing |
| Authentication | Brute Force |
| Authentication | Default Credentials |
| Authentication | Authentication Enumeration |
| Authentication | Password Reset Issues |
| Session Security | Session Vulnerabilities |
| Request Security | CSRF |
| Request Security | SSRF |
| Request Security | CORS Misconfiguration |
| Other | Clickjacking |
| Other | HTTP Method Issues |
| Other | CRLF Injection |
| Other | HTTP Parameter Pollution |
| Other | Server-Side Includes (SSI) |
| Other | Backup File Exposure |
| Other | Business Logic Vulnerabilities |

*The available modules and their individual implementations can be explored in the `labs/` directory.*

## 🧰 Technology Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Local Server:** Apache
- **Development Environment:** XAMPP
- **Version Control:** Git and GitHub

## 📁 Project Structure

```text
VulnApp/
│
├── admin/             # Admin section
├── css/               # Stylesheets
├── images/            # Project images
├── includes/          # Database and common PHP files
├── js/                # JavaScript files
├── labs/              # Vulnerability practice modules
├── pages/             # Additional application pages
├── uploads/           # Upload directory
│
├── index.php          # Main application page
├── login.php          # Login functionality
├── register.php       # User registration
├── profile.php        # User profile
├── products.php       # Product-related page
├── setup.sql          # Database setup
├── logout.php         # Logout functionality
└── README.md
```

## ⚙️ Installation and Setup

Follow these steps to run VulnApp locally.

### 1. Install XAMPP

Download and install XAMPP:

https://www.apachefriends.org/

Start these services from the XAMPP Control Panel:

- Apache
- MySQL

### 2. Clone the Repository

Open your terminal and run:

```bash
cd C:\xampp\htdocs
git clone https://github.com/rishi780870/VulnApp.git
```

### 3. Configure the Database

1. Open phpMyAdmin:

   http://localhost/phpmyadmin

2. Create a database named:

   `vulnapp`

3. Select the database.
4. Open the **Import** tab.
5. Import the project's `setup.sql` file.

### 4. Configure Database Connection

Open:

`includes/db.php`

The default local XAMPP configuration is:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vulnapp');
```

Adjust these settings if your local MySQL configuration is different.

### 5. Run the Application

Open your browser and visit:

http://localhost/VulnApp/

The application should now be accessible through your local XAMPP server.

## 📊 Security Logging

VulnApp includes a SIEM-style logging function to record application security events.

The logging functionality captures information such as:

- Event severity level
- Event type
- Event message
- IP address
- User agent
- Username
- Request URL
- Additional event payload

This provides an opportunity to understand how application-level security events can be recorded and monitored.

## 🎓 Learning Outcomes

By working with VulnApp, learners can gain practical exposure to:

- Web application security fundamentals.
- OWASP-related vulnerability concepts.
- Authentication and authorization weaknesses.
- Secure coding practices.
- HTTP request and response behavior.
- Database security.
- Security event logging and monitoring.
- Ethical hacking methodologies.

## ⚠️ Important Security Notice

VulnApp is intentionally vulnerable.

- Use it only on localhost or an isolated lab network.
- Do not deploy it on a public-facing server.
- Do not use it against systems without explicit authorization.
- Never use real credentials or sensitive personal data.
- Keep the application isolated from production environments.

This project is intended strictly for educational and cybersecurity research purposes.

## 👨‍💻 Author

**Rishikesh Kumar**

GitHub: https://github.com/rishi780870

## 📜 License

This project is intended for educational and research purposes. Add an explicit open-source license before allowing others to reuse, modify, or distribute the project.