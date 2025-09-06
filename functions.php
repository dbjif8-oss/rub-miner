<?php
require_once 'config.php';

// User functions
function register_user($username, $password, $payeer_account) {
    global $conn;

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password, payeer_account) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password_hash, $payeer_account);

    return $stmt->execute();
}

function authenticate_user($username, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            return true;
        }
    }

    return false;
}

function get_user_id($username) {
    global $conn;

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        return $user['id'];
    }

    return false;
}

function get_user_data($user_id) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    }

    return false;
}

function is_admin($user_id) {
    global $conn;

    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        return $user['username'] === ADMIN_USERNAME;
    }

    return false;
}

function username_exists($username) {
    global $conn;

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0;
}

// Mining functions
function mine_rub($user_id) {
    global $conn;

    // Get user data
    $user_data = get_user_data($user_id);

    // Check if user can mine (cooldown)
    $last_mine_time = new DateTime($user_data['last_mine_time'] ?? '1970-01-01');
    $now = new DateTime();
    $diff = $now->getTimestamp() - $last_mine_time->getTimestamp();

    // Set cooldown to 1 minute (60 seconds)
    if ($diff < 60) {
        return false; // Cooldown not finished
    }

    // Add mining reward
    $amount = MINING_REWARD;

    // Update user balance
    $new_balance = $user_data['balance'] + $amount;
    $stmt = $conn->prepare("UPDATE users SET balance = ?, total_mined = total_mined + ?, today_mined = today_mined + ?, last_mine_time = NOW() WHERE id = ?");
    $stmt->bind_param("dddi", $new_balance, $amount, $amount, $user_id);
    $stmt->execute();

    // Record transaction
    record_transaction($user_id, 'mining', $amount);

    return true;
}

function get_mining_stats($user_id) {
    global $conn;

    $user_data = get_user_data($user_id);

    // Reset daily mining at midnight
    $today = date('Y-m-d');
    $last_reset = date('Y-m-d', strtotime($user_data['last_mine_time'] ?? '1970-01-01'));

    if ($today !== $last_reset) {
        // Reset today's mined amount
        $stmt = $conn->prepare("UPDATE users SET today_mined = 0 WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // Get updated user data
        $user_data = get_user_data($user_id);
    }

    return [
        'today_mined' => $user_data['today_mined'],
        'total_mined' => $user_data['total_mined']
    ];
}

// Double game functions
function play_double_game($user_id, $amount, $choice) {
    global $conn;

    // Get user data
    $user_data = get_user_data($user_id);

    // Check if user has enough balance
    if ($user_data['balance'] < $amount) {
        return false;
    }

    // Generate random result (up or down)
    $result = (rand(0, 1) === 0) ? 'up' : 'down';

    // Determine if user won
    $won = ($result === $choice);

    if ($won) {
        // Calculate winnings
        $winnings = $amount * DOUBLE_MULTIPLIER;
        $new_balance = $user_data['balance'] - $amount + $winnings;

        // Update user balance
        $stmt = $conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $stmt->bind_param("di", $new_balance, $user_id);
        $stmt->execute();

        // Record transaction
        record_transaction($user_id, 'double_win', $winnings - $amount);
    } else {
        // User lost
        $new_balance = $user_data['balance'] - $amount;

        // Update user balance
        $stmt = $conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $stmt->bind_param("di", $new_balance, $user_id);
        $stmt->execute();

        // Record transaction
        record_transaction($user_id, 'double_loss', -$amount);
    }

    return true;
}

// Withdrawal functions
function validate_payeer($payeer_account) {
    // Simple validation for Payeer account (starts with P followed by digits)
    return preg_match('/^P\d{7}$/', $payeer_account);
}

function process_withdrawal($user_id, $amount, $payeer_account) {
    global $conn;

    // Get user data
    $user_data = get_user_data($user_id);

    // Check if user has enough balance
    if ($user_data['balance'] < $amount) {
        return false;
    }

    // Check minimum withdrawal
    if ($amount < MIN_WITHDRAWAL) {
        return false;
    }

    // Update user balance
    $new_balance = $user_data['balance'] - $amount;
    $stmt = $conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
    $stmt->bind_param("di", $new_balance, $user_id);
    $stmt->execute();

    // Record transaction
    record_transaction($user_id, 'withdrawal', -$amount);

    // In a real application, you would process the withdrawal to Payeer here
    // For now, we'll just log it
    error_log("Withdrawal request: User ID {$user_id}, Amount {$amount} RUB, Payeer {$payeer_account}");

    return true;
}

// Transaction functions
function record_transaction($user_id, $type, $amount) {
    global $conn;

    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $user_id, $type, $amount);
    $stmt->execute();

    return true;
}

// Banner functions
function add_banner($title, $code, $position) {
    global $conn;

    $stmt = $conn->prepare("INSERT INTO banners (title, code, position) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $code, $position);
    $stmt->execute();

    return true;
}

function get_all_banners() {
    global $conn;

    $result = $conn->query("SELECT * FROM banners ORDER BY position, id");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_active_banners() {
    global $conn;

    // In a real application, you might want to filter by active status
    $result = $conn->query("SELECT * FROM banners ORDER BY position, id");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function delete_banner($banner_id) {
    global $conn;

    $stmt = $conn->prepare("DELETE FROM banners WHERE id = ?");
    $stmt->bind_param("i", $banner_id);
    $stmt->execute();

    return true;
}

// Admin functions
function authenticate_admin($username, $password) {
    return $username === ADMIN_USERNAME && $password === ADMIN_PASSWORD;
}

function get_admin_id($username) {
    global $conn;

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        return $user['id'];
    }

    return false;
}
