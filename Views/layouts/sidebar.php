<?php
$currentPage = $_GET['page']   ?? 'dashboard';
$currentAct  = $_GET['action'] ?? 'index';
?>
<aside class="sidebar">
    <div class="sidebar-brand"> <!-- Brand -->
        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">SF</div>
            <div>
                <div class="sidebar-logo-text">SmartFlood</div>
                <div class="sidebar-logo-sub">Sensor Monitoring</div>
            </div>
        </div>
    </div>
    <!-- Nav -->
    <nav class="sidebar-nav">
        <div class="nav-section-title">Menu</div>
        <a href="<?= BASE_URL ?>/?page=dashboard"
           class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <!-- Dashboard icon -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.
                      25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 
                      6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 
                      2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            Dashboard
        </a>
        <a href="<?= BASE_URL ?>/?page=monitoring" class="nav-link <?= $currentPage === 'monitoring' ? 'active' : '' ?>">
            <!-- Chart icon -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 
                      0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.
                      25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 
                      1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
            </svg>
            Data Monitoring
        </a>
        <a href="<?= BASE_URL ?>/?page=monitoring&action=create"
           class="nav-link <?= ($currentPage === 'monitoring' && $currentAct === 'create') ? 'active' : '' ?>">
            <!-- Plus icon -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Monitoring
        </a>
    </nav>
    <div class="sidebar-footer"> <!-- User & Logout -->
        <div class="user-info">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_nama'] ?? 'U', 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars($_SESSION['user_nama'] ?? '') ?></div>
                <div class="user-role">Operator</div>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/?page=logout" class="nav-link" style="color:#f87171">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.
                      5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
            </svg>
            Logout
        </a>
    </div>
</aside>

