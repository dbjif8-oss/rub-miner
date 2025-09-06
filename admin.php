<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || !is_admin($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Handle banner upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_banner'])) {
    $title = $_POST['title'] ?? '';
    $code = $_POST['code'] ?? '';
    $position = $_POST['position'] ?? '';

    if (!empty($title) && !empty($code) && !empty($position)) {
        add_banner($title, $code, $position);
        $success = "Banner added successfully!";
    }
}

// Handle banner deletion
if (isset($_GET['delete_banner'])) {
    delete_banner($_GET['delete_banner']);
    header('Location: admin.php');
    exit;
}

// Get all banners
$banners = get_all_banners();

$page_title = "Admin Panel - RUB Miner";
include 'admin_header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h2>Admin Panel</h2>

            <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">
                    <h3>Add New Banner</h3>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="title">Banner Title:</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>

                        <div class="form-group">
                            <label for="code">Banner Code:</label>
                            <textarea class="form-control" id="code" name="code" rows="5" required></textarea>
                            <small class="form-text text-muted">Enter HTML code for the banner</small>
                        </div>

                        <div class="form-group">
                            <label for="position">Position:</label>
                            <select class="form-control" id="position" name="position" required>
                                <option value="sidebar">Sidebar</option>
                                <option value="top">Top of Page</option>
                                <option value="bottom">Bottom of Page</option>
                            </select>
                        </div>

                        <button type="submit" name="add_banner" class="btn btn-primary">Add Banner</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>Manage Banners</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($banners)): ?>
                    <p>No banners found.</p>
                    <?php else: ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Position</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($banners as $banner): ?>
                            <tr>
                                <td><?php echo $banner['id']; ?></td>
                                <td><?php echo htmlspecialchars($banner['title']); ?></td>
                                <td><?php echo $banner['position']; ?></td>
                                <td>
                                    <a href="edit_banner.php?id=<?php echo $banner['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="?delete_banner=<?php echo $banner['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this banner?');">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
