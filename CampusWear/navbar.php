<header class="bg-white shadow-sm sticky-top">
    <div class="container py-3 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0 fw-bold text-primary" style="cursor:pointer;" onclick="location.href='index.php'">
            <?php echo defined('SITE_NAME') ? SITE_NAME : 'CampusWear'; ?>
        </h1>
        <nav class="d-flex align-items-center gap-4">
            <a href="index.php" class="text-decoration-none text-dark fw-bold small">HOME</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="#" class="text-decoration-none text-dark fw-bold small" onclick="openHistory()">HISTORY</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="admin.php" class="text-decoration-none text-dark fw-bold small">ADMIN</a>
                <?php endif; ?>
                <span class="fw-bold text-primary border-start ps-4">Hi, <?php echo htmlspecialchars($_SESSION['user']); ?>!</span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill ms-2">Logout</a>
            <?php else: ?>
                <a href="#about-section" class="text-decoration-none text-dark fw-bold small">ABOUT US</a>
                <a href="auth.php" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">LOGIN</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
