<header class="bg-white shadow-sm sticky-top">
    <div class="container py-3 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0 fw-bold" style="cursor:pointer; color: var(--primary-color);" onclick="location.href='index.php'">
            <?php echo defined('SITE_NAME') ? SITE_NAME : 'CampusWear'; ?>
        </h1>
            <nav class="d-flex align-items-center gap-4">
                <a href="index.php" class="text-decoration-none text-dark fw-bold small">HOME</a>
                <a href="feedback.php" class="text-decoration-none text-dark fw-bold small">FEEDBACK</a>
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="#" class="text-decoration-none text-dark fw-bold small" onclick="openHistory()">HISTORY</a>
                    <?php 
                    $userRole = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : 'user';
                    if ($userRole === 'admin'): ?>
                        <a href="admin_dashboard.php" class="text-decoration-none text-dark fw-bold small">DASHBOARD</a>
                        <a href="admin.php" class="text-decoration-none text-dark fw-bold small">ADMIN</a>
                    <?php endif; ?>
                    <span class="fw-bold border-start ps-4" style="color: var(--primary-color);">Hi, <?php echo htmlspecialchars($_SESSION['user']); ?>!</span>
                    <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill ms-2">Logout</a>
                <?php else: ?>
                    <a href="#about-section" class="text-decoration-none text-dark fw-bold small">ABOUT US</a>
                    <a href="auth.php" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">LOGIN</a>
                <?php endif; ?>
            </nav>
    </div>
</header>
