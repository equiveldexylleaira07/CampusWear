<?php
require_once 'config/config.php';

// Check if user is admin (case-insensitive check)
if (!isset($_SESSION['user'])) {
    header('Location: auth.php');
    exit;
}

$userRole = strtolower(trim($_SESSION['role'] ?? 'user'));
if ($userRole !== 'admin') {
    // If not admin, redirect to customer homepage
    header('Location: index.php');
    exit;
}

$pageTitle = 'Feedback Management';
include 'includes/header.php';
include 'includes/admin_navbar.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id = intval($_POST['id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE feedback SET status = '$status' WHERE id = $id");
    header('Location: admin_feedback.php');
    exit;
}

// Get all feedback
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT f.*, u.username FROM feedback f LEFT JOIN users u ON f.user_id = u.id";
if ($filter !== 'all') {
    $filter = $conn->real_escape_string($filter);
    $sql .= " WHERE f.status = '$filter'";
}
$sql .= " ORDER BY f.created_at DESC";
$feedback = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: var(--primary-color);"><i class="fas fa-comments me-2"></i>Feedback Management</h2>
        <div>
            <a href="admin_dashboard.php" class="btn rounded-pill" style="border-color: var(--primary-color); color: var(--primary-color);">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Filter Tabs -->
    <ul class="nav nav-pills mb-4">
        <li class="nav-item">
            <a class="nav-link <?php echo $filter === 'all' ? 'active' : ''; ?>" href="admin_feedback.php?filter=all">All</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $filter === 'pending' ? 'active' : ''; ?>" href="admin_feedback.php?filter=pending">Pending</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $filter === 'reviewed' ? 'active' : ''; ?>" href="admin_feedback.php?filter=reviewed">Reviewed</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $filter === 'resolved' ? 'active' : ''; ?>" href="admin_feedback.php?filter=resolved">Resolved</a>
        </li>
    </ul>

    <!-- Feedback List -->
    <div class="row g-4">
        <?php if (empty($feedback)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No feedback found.</div>
            </div>
        <?php else: ?>
            <?php foreach ($feedback as $item): ?>
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($item['subject']); ?></h5>
                                    <div class="small text-muted">
                                        <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($item['name']); ?>
                                        <?php if ($item['username']): ?>
                                            <span class="ms-2">(@<?php echo htmlspecialchars($item['username']); ?>)</span>
                                        <?php endif; ?>
                                        <span class="ms-2"><i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($item['email']); ?></span>
                                    </div>
                                </div>
                                <div>
                                    <span class="badge bg-<?php 
                                        echo $item['type'] === 'report' ? 'danger' : 
                                            ($item['type'] === 'complaint' ? 'warning' : 
                                            ($item['type'] === 'suggestion' ? 'info' : 'primary')); 
                                    ?>"><?php echo ucfirst($item['type']); ?></span>
                                    <span class="badge bg-<?php 
                                        echo $item['status'] === 'resolved' ? 'success' : 
                                            ($item['status'] === 'reviewed' ? 'info' : 'warning'); 
                                    ?> ms-1"><?php echo ucfirst($item['status']); ?></span>
                                </div>
                            </div>
                            
                            <p class="mb-3"><?php echo nl2br(htmlspecialchars($item['message'])); ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i><?php echo date('M d, Y h:i A', strtotime($item['created_at'])); ?>
                                </small>
                                
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $item['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="reviewed" <?php echo $item['status'] === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                        <option value="resolved" <?php echo $item['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
