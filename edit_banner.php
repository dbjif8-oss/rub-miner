<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || !is_admin($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Get banner ID
$banner_id = $_GET['id'] ?? 0;

// Check if banner exists
if ($banner_id <= 0) {
    header('Location: admin.php');
    exit;
}

// Get banner data
global $conn;
$stmt = $conn->prepare("SELECT * FROM banners WHERE id = ?");
$stmt->bind_param("i", $banner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: admin.php');
    exit;
}

$banner = $result->fetch_assoc();

// Handle form submission
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $code = $_POST['code'] ?? '';
    $position = $_POST['position'] ?? '';

    if (!empty($title) && !empty($code) && !empty($position)) {
        // Update banner
        $stmt = $conn->prepare("UPDATE banners SET title = ?, code = ?, position = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $code, $position, $banner_id);

        if ($stmt->execute()) {
            $success = "Banner updated successfully!";
        } else {
            $error = "Error updating banner. Please try again.";
        }
    } else {
        $error = "All fields are required.";
    }
}

$page_title = "Edit Banner - " . SITE_NAME;
include 'admin_header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Edit Banner</h2>

            <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3>Update Banner Information</h3>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="title">Banner Title:</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($banner['title']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="code">Banner Code:</label>
                            <textarea class="form-control" id="code" name="code" rows="5" required><?php echo htmlspecialchars($banner['code']); ?></textarea>
                            <small class="form-text text-muted">Enter HTML code for the banner</small>
                        </div>

                        <div class="form-group">
                            <label for="position">Position:</label>
                            <select class="form-control" id="position" name="position" required>
                                <option value="sidebar" <?php echo $banner['position'] === 'sidebar' ? 'selected' : ''; ?>>Sidebar</option>
                                <option value="top" <?php echo $banner['position'] === 'top' ? 'selected' : ''; ?>>Top of Page</option>
                                <option value="bottom" <?php echo $banner['position'] === 'bottom' ? 'selected' : ''; ?>>Bottom of Page</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-danger">Update Banner</button>
                        <a href="admin.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
