<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_data = get_user_data($user_id);

// Get mining statistics
$mining_stats = get_mining_stats($user_id);

// Get banners for display
$banners = get_active_banners();

// Handle mining action
if (isset($_POST['mine'])) {
    mine_rub($user_id);
    header('Location: index.php');
    exit;
}

// Handle double game
if (isset($_POST['double'])) {
    $amount = floatval($_POST['amount']);
    $choice = $_POST['choice'];

    if ($amount > 0 && $amount <= $user_data['balance']) {
        play_double_game($user_id, $amount, $choice);
        header('Location: index.php');
        exit;
    }
}

// Handle withdrawal
if (isset($_POST['withdraw'])) {
    $amount = floatval($_POST['amount']);
    $payeer_account = $_POST['payeer_account'];

    if ($amount > 0 && $amount <= $user_data['balance'] && validate_payeer($payeer_account)) {
        process_withdrawal($user_id, $amount, $payeer_account);
        header('Location: index.php');
        exit;
    }
}

$page_title = "RUB Miner Dashboard";
include 'header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h3>Mining Dashboard</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h4>Your Balance: <span class="badge badge-success"><?php echo number_format($user_data['balance'], 2); ?> RUB</span></h4>
                        <p>Mined Today: <?php echo number_format($mining_stats['today_mined'], 2); ?> RUB</p>
                        <p>Total Mined: <?php echo number_format($mining_stats['total_mined'], 2); ?> RUB</p>
                    </div>

                    <form method="post" class="mb-3">
                        <button type="submit" name="mine" class="btn btn-primary btn-lg">Mine RUB (0.50 RUB per click)</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3>Double Game</h3>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="amount">Amount (RUB):</label>
                            <input type="number" class="form-control" id="amount" name="amount" min="0.01" max="<?php echo $user_data['balance']; ?>" step="0.01" value="1.00" required>
                        </div>

                        <div class="form-group">
                            <label>Choose:</label>
                            <div class="btn-group" data-toggle="buttons">
                                <label class="btn btn-primary">
                                    <input type="radio" name="choice" value="up" required> Up (1.9x)
                                </label>
                                <label class="btn btn-primary">
                                    <input type="radio" name="choice" value="down" required> Down (1.9x)
                                </label>
                            </div>
                        </div>

                        <button type="submit" name="double" class="btn btn-success">Play Double Game</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h3>Withdraw Funds</h3>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="payeer_account">Payeer Account:</label>
                            <input type="text" class="form-control" id="payeer_account" name="payeer_account" placeholder="P1000000" required>
                        </div>

                        <div class="form-group">
                            <label for="amount">Amount (RUB):</label>
                            <input type="number" class="form-control" id="amount" name="amount" min="1.00" max="<?php echo $user_data['balance']; ?>" step="1.00" value="1.00" required>
                        </div>

                        <button type="submit" name="withdraw" class="btn btn-danger">Withdraw</button>
                    </form>
                </div>
            </div>

            <?php foreach ($banners as $banner): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <?php echo $banner['code']; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
