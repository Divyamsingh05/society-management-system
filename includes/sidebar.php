<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="logo-container">
        <div class="logo-icon">S+</div>
        <div class="logo-text">SocietyPlus</div>
    </div>

    <ul class="nav-links">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="members.php" class="nav-link <?php echo ($current_page == 'members.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Members</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="notices.php" class="nav-link <?php echo ($current_page == 'notices.php') ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i>
                <span>Notice Board</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="maintenance.php" class="nav-link <?php echo ($current_page == 'maintenance.php') ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Maintenance</span>
            </a>
        </li>
    </ul>

    <div class="nav-links" style="margin-top: auto;">
        <li class="nav-item">
            <a href="auth.php?logout=1" class="nav-link" style="color: var(--danger);">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </div>
</aside>
