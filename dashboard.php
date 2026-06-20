<?php
include('auth.php');
include('db.php');
include('includes/header.php');
include('includes/sidebar.php');

// Fetch Stats
$total_members = $conn->query("SELECT COUNT(*) as count FROM members")->fetch_assoc()['count'];
$total_notices = $conn->query("SELECT COUNT(*) as count FROM notices")->fetch_assoc()['count'];
$total_maintenance = $conn->query("SELECT COUNT(*) as count FROM maintenance WHERE status = 'unpaid'")->fetch_assoc()['count'];

$recent_notices = $conn->query("SELECT * FROM notices ORDER BY created_at DESC LIMIT 3");
?>

<main class="main-content">
    <header class="page-header">
        <h1 class="page-title">Dashboard Overview</h1>
        <p class="page-subtitle">Welcome back, <b><?php echo $_SESSION['full_name']; ?></b></p>
    </header>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon" style="background: rgba(99, 102, 241, 0.1); color: var(--primary);">
                    <i class="fas fa-users fa-lg"></i>
                </div>
            </div>
            <div class="stat-value"><?php echo $total_members; ?></div>
            <div class="stat-label">Total Residents</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1); color: var(--success);">
                    <i class="fas fa-bullhorn fa-lg"></i>
                </div>
            </div>
            <div class="stat-value"><?php echo $total_notices; ?></div>
            <div class="stat-label">Active Notices</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
                    <i class="fas fa-clock fa-lg"></i>
                </div>
            </div>
            <div class="stat-value"><?php echo $total_maintenance; ?></div>
            <div class="stat-label">Pending Payments</div>
        </div>
    </div>

    <div class="grid-2" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-newspaper" style="color: var(--primary);"></i> Recent Activity
            </h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_payments = $conn->query("SELECT m.full_name, mt.status FROM maintenance mt JOIN members m ON mt.member_id = m.id ORDER BY mt.id DESC LIMIT 5");
                        while($pay = $recent_payments->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $pay['full_name']; ?></td>
                            <td>Monthly Maintenance</td>
                            <td>
                                <span class="status-badge <?php echo ($pay['status'] == 'paid') ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo ucfirst($pay['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-bell" style="color: var(--primary);"></i> Important Notices
            </h3>
            <div class="notice-list">
                <?php while($notice = $recent_notices->fetch_assoc()): ?>
                <div style="padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                    <h4 style="font-size: 0.95rem; margin-bottom: 4px;"><?php echo $notice['title']; ?></h4>
                    <p style="font-size: 0.85rem; color: var(--text-muted);"><?php echo substr($notice['content'], 0, 80); ?>...</p>
                    <small style="color: var(--primary); font-weight: 500;">
                        Exp: <?php echo date('M d, Y', strtotime($notice['expiry_date'])); ?>
                    </small>
                </div>
                <?php endwhile; ?>
            </div>
            <a href="notices.php" style="display: block; text-align: center; font-size: 0.9rem; color: var(--primary); text-decoration: none; font-weight: 600;">View All</a>
        </div>
    </div>
</main>

</div> <!-- End app-container from header -->
</body>
</html>
