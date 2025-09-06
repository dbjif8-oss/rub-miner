<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || !is_admin($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Get all transactions
global $conn;
$transactions = $conn->query("
    SELECT t.id, t.type, t.amount, t.created_at, u.username 
    FROM transactions t 
    JOIN users u ON t.user_id = u.id 
    ORDER BY t.created_at DESC
");

$page_title = "Transactions - " . SITE_NAME;
include 'admin_header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Transactions</h2>

            <div class="card">
                <div class="card-header">
                    <h3>All Transactions</h3>
                </div>
                <div class="card-body">
                    <?php if ($transactions->num_rows > 0): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($transaction = $transactions->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $transaction['id']; ?></td>
                                <td><?php echo htmlspecialchars($transaction['username']); ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $transaction['type'] === 'mining' ? 'success' : 
                                             ($transaction['type'] === 'double_win' ? 'primary' : 
                                              ($transaction['type'] === 'double_loss' ? 'danger' : 
                                               ($transaction['type'] === 'withdrawal' ? 'warning' : 'info')));
                                    ?>">
                                        <?php echo $transaction['type']; ?>
                                    </span>
                                </td>
                                <td class="<?php echo $transaction['amount'] > 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $transaction['amount'] > 0 ? '+' : ''; ?><?php echo number_format($transaction['amount'], 2); ?> RUB
                                </td>
                                <td><?php echo date('Y-m-d H:i:s', strtotime($transaction['created_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <p>No transactions found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
