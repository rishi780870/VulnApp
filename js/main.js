function toggleTheme() {
    const html = document.documentElement;
    const current = html.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    document.cookie = 'theme=' + next + ';path=/;max-age=31536000';
    const btn = document.getElementById('theme-btn');
    if (btn) btn.textContent = next === 'dark' ? '🌙' : '☀️';
}
(function() {
    const t = document.cookie.match(/theme=([^;]+)/);
    const btn = document.getElementById('theme-btn');
    if (btn) btn.textContent = (t && t[1] === 'light') ? '☀️' : '🌙';
})();
