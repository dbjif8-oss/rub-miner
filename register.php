<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Handle registration form submission
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $payeer_account = $_POST['payeer_account'] ?? '';

    // Validation
    if (empty($username) || empty($password) || empty($payeer_account)) {
        $error = 'All fields are required';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!validate_payeer($payeer_account)) {
        $error = 'Invalid Payeer account format';
    } elseif (username_exists($username)) {
        $error = 'Username already exists';
    } else {
        // Register user
        if (register_user($username, $password, $payeer_account)) {
            $success = 'Registration successful! Please login.';
            // Redirect to login after a short delay
            header('refresh:2;url=login.php');
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}

$page_title = "Register - RUB Miner";
include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3>Create Account</h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password:</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>

                        <div class="form-group">
                            <label for="payeer_account">Payeer Account:</label>
                            <input type="text" class="form-control" id="payeer_account" name="payeer_account" placeholder="P1000000" required>
                            <small class="form-text text-muted">Enter your Payeer account number (e.g., P1000000)</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Register</button>
                    </form>

                    <div class="mt-3">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
