<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rub_miner');

// Connect to database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Site configuration
define('SITE_NAME', 'RUB Miner');
define('SITE_URL', 'http://localhost/rub');
define('MINING_REWARD', 0.50); // RUB per click
define('DOUBLE_MULTIPLIER', 1.9); // 1.9x for double game
define('MIN_WITHDRAWAL', 1.00); // Minimum withdrawal amount

// Admin credentials (for demo purposes)
// In production, use a secure authentication system
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// Initialize database tables if they don't exist
function initialize_database() {
    global $conn;

    // Users table
    $users_table = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        payeer_account VARCHAR(50) NOT NULL,
        balance DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        total_mined DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        today_mined DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        last_mine_time DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";

    // Banners table
    $banners_table = "CREATE TABLE IF NOT EXISTS banners (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(100) NOT NULL,
        code TEXT NOT NULL,
        position VARCHAR(50) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";

    // Transactions table
    $transactions_table = "CREATE TABLE IF NOT EXISTS transactions (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        type ENUM('deposit', 'mining', 'double_win', 'double_loss', 'withdrawal') NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";

    // Execute table creation queries
    $conn->query($users_table);
    $conn->query($banners_table);
    $conn->query($transactions_table);

    // Create default admin account if it doesn't exist
    $admin_check = $conn->query("SELECT id FROM users WHERE username = '" . ADMIN_USERNAME . "'");
    if ($admin_check->num_rows == 0) {
        $password_hash = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (username, password, payeer_account) VALUES ('" . ADMIN_USERNAME . "', '" . $password_hash . "', 'P000000')");
    }
}

// Call initialization function
initialize_database();
