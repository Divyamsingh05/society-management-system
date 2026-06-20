<?php
include('auth.php');
include('db.php');

// Handle Payment
if (isset($_GET['pay'])) {
    $id = sanitize($_GET['pay']);
    $today = date('Y-m-d');
    $conn->query("UPDATE maintenance SET status = 'paid', payment_date = '$today' WHERE id = $id");
    header("Location: maintenance.php");
}

// Handle Add Bill
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_bill'])) {
    $m_id = sanitize($_POST['member_id']);
    $amount = sanitize($_POST['amount']);
    $due = sanitize($_POST['due_date']);

    $conn->query("INSERT INTO maintenance (member_id, amount, due_date, status) VALUES ('$m_id', '$amount', '$due', 'unpaid')");
    header("Location: maintenance.php");
}

include('includes/header.php');
include('includes/sidebar.php');

$bills = $conn->query("SELECT m.full_name, m.flat_no, mt.* FROM maintenance mt JOIN members m ON mt.member_id = m.id ORDER BY mt.due_date DESC");
$members_list = $conn->query("SELECT id, full_name, flat_no FROM members ORDER BY flat_no ASC");
?>

<main class="main-content">
    <header class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 class="page-title">Maintenance Bills</h1>
            <p class="page-subtitle">Track payments and generate new maintenance invoices</p>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('billModal').style.display='flex'">
            <i class="fas fa-plus"></i> Generate New Bill
        </button>
    </header>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Resident</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($bill = $bills->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <b><?php echo $bill['flat_no']; ?></b><br>
                            <small color="var(--text-muted)"><?php echo $bill['full_name']; ?></small>
                        </td>
                        <td>₹<?php echo number_format($bill['amount'], 2); ?></td>
                        <td><?php echo date('M d, Y', strtotime($bill['due_date'])); ?></td>
                        <td>
                            <span class="status-badge <?php echo ($bill['status'] == 'paid') ? 'badge-success' : 'badge-danger'; ?>">
                                <?php echo ucfirst($bill['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $bill['payment_date'] ? date('M d, Y', strtotime($bill['payment_date'])) : '-'; ?></td>
                        <td>
                            <?php if($bill['status'] == 'unpaid'): ?>
                                <a href="?pay=<?php echo $bill['id']; ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;" onclick="return confirm('Mark as paid?')">
                                    <i class="fas fa-check"></i> Mark Paid
                                </a>
                            <?php else: ?>
                                <span style="color: var(--success); font-weight: 600;"><i class="fas fa-check-double"></i> Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Adding Bill -->
    <div id="billModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center;">
        <div class="card" style="width: 100%; max-width: 500px; margin: 0;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                <h3 style="font-weight: 600;">Generate Maintenance Bill</h3>
                <button onclick="document.getElementById('billModal').style.display='none'" style="border: none; background: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Select Resident</label>
                    <select name="member_id" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none;" required>
                        <option value="">-- Choose Member --</option>
                        <?php while($m = $members_list->fetch_assoc()): ?>
                            <option value="<?php echo $m['id']; ?>"><?php echo $m['flat_no']; ?> - <?php echo $m['full_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Amount (₹)</label>
                    <input type="number" name="amount" placeholder="e.g. 1500" required>
                </div>
                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date" name="due_date" required>
                </div>
                <button type="submit" name="add_bill" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                    Confirm Bill Generation
                </button>
            </form>
        </div>
    </div>
</main>

</div>
</body>
</html>
