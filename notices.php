<?php
include('auth.php');
include('db.php');

// Handle Add Notice
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_notice'])) {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $expiry = sanitize($_POST['expiry_date']);

    $sql = "INSERT INTO notices (title, content, expiry_date) VALUES ('$title', '$content', '$expiry')";
    $conn->query($sql);
    header("Location: notices.php");
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = sanitize($_GET['delete']);
    $conn->query("DELETE FROM notices WHERE id = $id");
    header("Location: notices.php");
}

include('includes/header.php');
include('includes/sidebar.php');

$notices = $conn->query("SELECT * FROM notices ORDER BY created_at DESC");
?>

<main class="main-content">
    <header class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 class="page-title">Notice Board</h1>
            <p class="page-subtitle">Announcements and important society alerts</p>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('noticeModal').style.display='flex'">
            <i class="fas fa-plus"></i> Post New Notice
        </button>
    </header>

    <div class="grid-notices" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
        <?php while($notice = $notices->fetch_assoc()): ?>
        <div class="card" style="margin: 0; position: relative;">
            <a href="?delete=<?php echo $notice['id']; ?>" style="position: absolute; top: 1.5rem; right: 1.5rem; color: var(--danger); font-size: 1rem;" onclick="return confirm('Delete this notice?')">
                <i class="fas fa-trash"></i>
            </a>
            <div style="font-size: 0.8rem; color: var(--primary); font-weight: 600; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 6px;">
                <i class="far fa-calendar-alt"></i> Posted: <?php echo date('M d, Y', strtotime($notice['created_at'])); ?>
            </div>
            <h3 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-dark);"><?php echo $notice['title']; ?></h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.5; margin-bottom: 1.5rem;">
                <?php echo nl2br($notice['content']); ?>
            </p>
            <div style="background: #f1f5f9; padding: 10px 15px; border-radius: 10px; font-size: 0.85rem; font-weight: 500;">
                <i class="fas fa-hourglass-end" style="color: var(--danger); margin-right: 6px;"></i> Expires: <?php echo date('M d, Y', strtotime($notice['expiry_date'])); ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Modal for Adding Notice -->
    <div id="noticeModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center;">
        <div class="card" style="width: 100%; max-width: 500px; margin: 0;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                <h3 style="font-weight: 600;">Post New Notice</h3>
                <button onclick="document.getElementById('noticeModal').style.display='none'" style="border: none; background: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Notice Title</label>
                    <input type="text" name="title" placeholder="Emergency Water Supply Interruption" required>
                </div>
                <div class="form-group">
                    <label>Content / Details</label>
                    <textarea name="content" rows="5" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-family: inherit;" required></textarea>
                </div>
                <div class="form-group">
                    <label>Expiry Date</label>
                    <input type="date" name="expiry_date" required>
                </div>
                <button type="submit" name="add_notice" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                    Publish Notice
                </button>
            </form>
        </div>
    </div>
</main>

</div>
</body>
</html>
