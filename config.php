<?php

define('SYSTEM_NAME_AR', 'نظام تتبّع الموظفين');
define('SYSTEM_NAME_EN', 'Employee Tracking System');


// Fill in your own database settings.
// config.example.php shows the same block with empty values.
$host     = 'localhost';
$dbname   = 'company_system_db';
$username = 'YOUR_DB_USERNAME';
$password = 'YOUR_DB_PASSWORD';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

echo '
<script>
function toggleDarkMode() {
    const isDark = document.body.classList.contains("dark-mode");
    if (isDark) {
        document.body.classList.remove("dark-mode");
        localStorage.setItem("theme", "light");
        updateDarkModeUI(false);
    } else {
        document.body.classList.add("dark-mode");
        localStorage.setItem("theme", "dark");
        updateDarkModeUI(true);
    }
}

function updateDarkModeUI(isDark) {
    const btn = document.getElementById("darkModeToggle");
    if (!btn) return;
    const icon = btn.querySelector("i");
    const text = btn.querySelector("span");
    if (isDark) {
        if(icon) icon.className = "fas fa-sun text-warning";
        if(text) text.innerText = "Light Mode";
    } else {
        if(icon) icon.className = "fas fa-moon";
        if(text) text.innerText = "Dark Mode";
    }
}

(function() {
    const savedTheme = localStorage.getItem("theme") || "light";
    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
    }
    window.addEventListener("DOMContentLoaded", () => {
        updateDarkModeUI(savedTheme === "dark");
        
        const navbar = document.querySelector(".navbar-top .d-flex.align-items-center.gap-3, .navbar-top .d-flex.align-items-center");
        if (navbar && !document.getElementById("darkModeToggle")) {
            const btnHtml = `
                <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" id="darkModeToggle" onclick="toggleDarkMode()">
                    <i class="fas fa-moon"></i> <span>Dark Mode</span>
                </button>`;
            navbar.insertAdjacentHTML("afterbegin", btnHtml);
            updateDarkModeUI(savedTheme === "dark");
        }
    });
})();
</script>
<style>
body.dark-mode {
    background-color: #121212 !important;
    color: #e0e0e0 !important;
}
body.dark-mode .sidebar {
    background-color: #1a1a1a !important;
}
body.dark-mode .sidebar a {
    color: #e0e0e0 !important;
}
body.dark-mode .sidebar a:hover, 
body.dark-mode .sidebar a.active {
    background-color: #2c2c2c !important;
}
body.dark-mode .navbar-top,
body.dark-mode .card-custom,
body.dark-mode .filter-section,
body.dark-mode .modal-content {
    background-color: #1e1e1e !important;
    color: #e0e0e0 !important;
    border-color: #2c2c2c !important;
}
body.dark-mode .text-dark,
body.dark-mode h4,
body.dark-mode h5,
body.dark-mode .form-label {
    color: #f1f1f1 !important;
}
body.dark-mode .table {
    color: #e0e0e0 !important;
    border-color: #2c2c2c !important;
}
body.dark-mode .table-light,
body.dark-mode .table-light > th,
body.dark-mode .table-light > td {
    background-color: #252525 !important;
    color: #e0e0e0 !important;
    border-color: #2c2c2c !important;
}
body.dark-mode .table-hover > tbody > tr:hover {
    background-color: #2a2a2a !important;
    color: #fff !important;
}
body.dark-mode .form-control,
body.dark-mode .form-select {
    background-color: #2d2d2d !important;
    border-color: #404040 !important;
    color: #fff !important;
}
body.dark-mode .form-control:focus,
body.dark-mode .form-select:focus {
    background-color: #2d2d2d !important;
    color: #fff !important;
    border-color: #3498db !important;
}
body.dark-mode .schedule-info {
    background-color: #252525 !important;
    border-color: #333 !important;
    color: #ccc !important;
}
</style>
';
?>