<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /vulnapp/login.php');
    exit;
}
require_once 'includes/db.php';
$page_title = 'About';
include 'includes/header.php';
?>

<style>
.about-wrap { max-width: 860px; margin: 0 auto; padding: 24px; }
.about-section { margin-bottom: 32px; }
.about-section h2 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border);
    color: var(--text);
}
.person-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 24px;
    display: flex;
    gap: 22px;
    align-items: flex-start;
}
.person-photo {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center top;
    flex-shrink: 0;
    border: 2px solid var(--border);
}
.person-name {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 4px;
    color: var(--text);
}
.person-role {
    font-size: 12px;
    color: var(--text2);
    margin-bottom: 10px;
}
.person-bio {
    font-size: 13px;
    color: var(--text2);
    line-height: 1.75;
    margin-bottom: 12px;
}
.skill-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 14px;
}
.stag {
    background: var(--bg3);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 3px 9px;
    font-size: 11px;
    color: var(--text2);
}
.gate-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: rgba(227,179,65,0.12);
    border: 1px solid rgba(227,179,65,0.3);
    color: #e3b341;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 10px;
}
.li-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: #0a66c2;
    color: #fff;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}
.li-btn:hover { opacity: 0.85; text-decoration: none; }
.disc-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 9px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
    color: var(--text2);
}
.disc-row:last-child { border-bottom: none; }
</style>

<div class="about-wrap">

    <!-- About VulnApp -->
    <div class="about-section">
        <h2>About VulnApp</h2>
        <div class="card">
            <p style="font-size:13px;color:var(--text2);line-height:1.8;margin-bottom:12px;">
                <b>VulnApp</b> is a deliberately vulnerable web application built for cybersecurity
                training and penetration testing practice. It covers real-world vulnerabilities from
                the <b>OWASP Web Application Security Testing Checklist</b> — including SQL Injection,
                XSS, LFI, Command Injection, CSRF, IDOR, File Upload, SSRF, XXE and many more.
            </p>
            <p style="font-size:13px;color:var(--text2);line-height:1.8;">
                Designed to be used with industry-standard tools like <b>Burp Suite, sqlmap, nmap,
                ffuf</b> and <b>commix</b> — giving hands-on experience similar to real-world
                organizational web application pentesting.
            </p>
            <div class="skill-tags" style="margin-top:14px;">
                <span class="stag">PHP</span>
                <span class="stag">MySQL</span>
                <span class="stag">XAMPP</span>
                <span class="stag">HTML / CSS / JS</span>
                <span class="stag">Burp Suite</span>
                <span class="stag">sqlmap</span>
                <span class="stag">nmap</span>
                <span class="stag">ffuf</span>
                <span class="stag">commix</span>
            </div>
        </div>
    </div>

    <!-- Creator -->
    <div class="about-section">
        <h2>About the Creator</h2>
        <div class="person-card">
            <img src="/vulnapp/images/rishi.jpg" alt="Rishikesh Kumar" class="person-photo">
            <div>
                <div class="person-name">Rishikesh Kumar</div>
                <div class="person-role">CSE Student &nbsp;|&nbsp; Cybersecurity Intern @ CDAC</div>
                <div class="gate-badge">&#127942; GATE 2026 Qualified</div>
                <p class="person-bio">
                    3rd year Computer Science Engineering student.
                    Currently completing a Cybersecurity Internship
                    at <b>CDAC (Centre for Development of Advanced Computing)</b>, where VulnApp
                    was built as a class project to provide real hands-on pentesting experience.
                </p>
                <div class="skill-tags">
                    <span class="stag">Cybersecurity</span>
                    <span class="stag">Web Pentesting</span>
                    <span class="stag">Linux</span>
                    <span class="stag">Python</span>
                    <span class="stag">Java</span>
                    <span class="stag">Kotlin</span>
                    <span class="stag">C / C++</span>
                    <span class="stag">Node.js</span>
                    <span class="stag">React</span>
                    <span class="stag">Firebase</span>
                    <span class="stag">Android Dev</span>
                    <span class="stag">Game Development</span>
                </div>
                <a href="https://www.linkedin.com/in/rishikesh-kumar-3a3694319"
                   target="_blank" class="li-btn">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="white">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853
                        0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9
                        1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337
                        7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063
                        2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0
                        .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24
                        23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                    LinkedIn
                </a>
            </div>
        </div>
    </div>

    <!-- Mentor -->
    <div class="about-section">
        <h2>Under the Guidance of</h2>
        <div class="person-card">
            <img src="/vulnapp/images/sir.jpg" alt="Prashant Srivastava" class="person-photo">
            <div>
                <div class="person-name">Prashant Srivastava</div>
                <div class="person-role">Project Engineer @ CDAC, Patna</div>
                <p class="person-bio">
                    This project was built under the expert guidance of <b>Prashant Srivastava Sir</b>,
                    Project Engineer at Centre for Development of Advanced Computing (CDAC), Patna.
                    Sir has extensive expertise in <b>Cybersecurity, Network Defense, Ethical Hacking
                    and Digital Forensics</b> — holding certifications in NDE, EHE and DFE.
                    His mentorship and direction made VulnApp possible.
                </p>
                <div class="skill-tags">
                    <span class="stag">Cybersecurity</span>
                    <span class="stag">Network Defense (NDE)</span>
                    <span class="stag">Ethical Hacking (EHE)</span>
                    <span class="stag">Digital Forensics (DFE)</span>
                    <span class="stag">CDAC Patna</span>
                </div>
                <a href="https://www.linkedin.com/in/prashantsrivastava-0a88b7282"
                   target="_blank" class="li-btn">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="white">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853
                        0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9
                        1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337
                        7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063
                        2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0
                        .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24
                        23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                    LinkedIn
                </a>
            </div>
        </div>
    </div>

    <!-- Disclaimer -->
    <div class="about-section">
        <h2>Disclaimer</h2>
        <div class="card">
            <p style="font-size:13px;color:var(--text2);line-height:1.75;margin-bottom:14px;">
                This application is <b>intentionally vulnerable</b> and designed for
                <b>educational and ethical security research purposes only</b>.
            </p>
            <div>
                <div class="disc-row">
                    <span>&#9989;</span>
                    <span>Use only in a <b>controlled, isolated lab environment</b></span>
                </div>
                <div class="disc-row">
                    <span>&#9989;</span>
                    <span>Only test on systems you <b>own or have explicit permission</b> to test</span>
                </div>
                <div class="disc-row">
                    <span>&#10060;</span>
                    <span><b>Do NOT deploy</b> this application on any public or production server</span>
                </div>
                <div class="disc-row">
                    <span>&#10060;</span>
                    <span><b>Do NOT use</b> techniques learned here for unauthorized access</span>
                </div>
                <div class="disc-row">
                    <span>&#10060;</span>
                    <span>The creator is <b>not responsible</b> for any misuse of this application</span>
                </div>
            </div>
            <p style="font-size:12px;color:var(--text3);margin-top:14px;font-style:italic;">
                By using VulnApp, you agree to use it solely for learning and ethical security research.
            </p>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
