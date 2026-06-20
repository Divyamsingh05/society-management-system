<?php
include('auth.php');
include('db.php');

// Handle Add Member
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_member'])) {
    $flat_no = sanitize($_POST['flat_no']);
    $full_name = sanitize($_POST['full_name']);
    $contact = sanitize($_POST['contact_no']);
    $email = sanitize($_POST['email']);
    $occupants = sanitize($_POST['occupants_count']);
    $status = sanitize($_POST['status']);
    $join_date = date('Y-m-d');

    $sql = "INSERT INTO members (flat_no, full_name, contact_no, email, occupants_count, status, join_date) 
            VALUES ('$flat_no', '$full_name', '$contact', '$email', '$occupants', '$status', '$join_date')";
    $conn->query($sql);
    header("Location: members.php");
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = sanitize($_GET['delete']);
    $conn->query("DELETE FROM members WHERE id = $id");
    header("Location: members.php");
}

include('includes/header.php');
include('includes/sidebar.php');

$members = $conn->query("SELECT * FROM members ORDER BY flat_no ASC");
?>

<main class="main-content">
    <header class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 class="page-title">Society Members</h1>
            <p class="page-subtitle">Manage all resident records and contact information</p>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('memberModal').style.display='flex'">
            <i class="fas fa-plus"></i> Add New Resident
        </button>
    </header>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Flat No</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Occupants</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($member = $members->fetch_assoc()): ?>
                    <tr>
                        <td><b><?php echo $member['flat_no']; ?></b></td>
                        <td><?php echo $member['full_name']; ?></td>
                        <td><?php echo $member['contact_no']; ?></td>
                        <td><?php echo $member['occupants_count']; ?> Person(s)</td>
                        <td>
                            <span class="status-badge <?php echo ($member['status'] == 'owner') ? 'badge-success' : 'badge-warning'; ?>">
                                <?php echo ucfirst($member['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?php echo $member['id']; ?>" style="color: var(--danger); font-size: 1.1rem; margin-left: 10px;" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Adding Member -->
    <div id="memberModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center;">
        <div class="card" style="width: 100%; max-width: 500px; margin: 0;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 2rem;">
                <h3 style="font-weight: 600;">Add New Member</h3>
                <button onclick="document.getElementById('memberModal').style.display='none'" style="border: none; background: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <form action="" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Flat Number</label>
                        <input type="text" name="flat_no" placeholder="e.g. A-101" required>
                    </div>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="John Doe" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact_no" placeholder="9876543210" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="john@example.com">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>No. of Occupants</label>
                        <input type="number" name="occupants_count" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none;">
                            <option value="owner">Owner</option>
                            <option value="tenant">Tenant</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="add_member" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                    Register Member
                </button>
            </form>
        </div>
    </div>
</main>

</div>
</body>
</html>
