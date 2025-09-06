<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || !is_admin($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Get all users
global $conn;
$users = $conn->query("
    SELECT id, username, payeer_account, balance, total_mined, today_mined, last_mine_time, created_at 
    FROM users 
    ORDER BY created_at DESC
");

$page_title = "Users - " . SITE_NAME;
include 'admin_header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Users</h2>

            <div class="card">
                <div class="card-header">
                    <h3>All Users</h3>
                </div>
                <div class="card-body">
                    <?php if ($users->num_rows > 0): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Payeer Account</th>
                                <th>Balance</th>
                                <th>Total Mined</th>
                                <th>Today Mined</th>
                                <th>Last Mine Time</th>
                                <th>Joined Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['payeer_account']); ?></td>
                                <td><?php echo number_format($user['balance'], 2); ?> RUB</td>
                                <td><?php echo number_format($user['total_mined'], 2); ?> RUB</td>
                                <td><?php echo number_format($user['today_mined'], 2); ?> RUB</td>
                                <td><?php echo $user['last_mine_time'] ? date('Y-m-d H:i:s', strtotime($user['last_mine_time'])) : 'Never'; ?></td>
                                <td><?php echo date('Y-m-d H:i:s', strtotime($user['created_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <p>No users found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
