<?php
/**
 * Admin ISC Database Sync Interface
 * Provides UI for syncing data between CampusWear and ISC databases
 */

require_once 'config/config.php';

// Check if user is admin
if (!isset($_SESSION['user'])) {
    header('Location: auth.php');
    exit;
}

$userRole = strtolower(trim($_SESSION['role'] ?? 'user'));
if ($userRole !== 'admin') {
    header('Location: index.php');
    exit;
}

$pageTitle = 'ISC Database Sync';
include 'includes/header.php';
include 'includes/admin_navbar.php';

// Handle sync actions
$sync_message = '';
$sync_type = '';

if (isset($_GET['sync']) && $_GET['sync'] === 'members') {
    // Trigger member sync via API
    $sync_message = 'Member sync initiated. Check API response below.';
    $sync_type = 'members';
} elseif (isset($_GET['sync']) && $_GET['sync'] === 'applications') {
    // Trigger application sync via API
    $sync_message = 'Application sync initiated. Check API response below.';
    $sync_type = 'applications';
}

// Get sync status
$member_sync_count = $conn->query("SELECT COUNT(*) as count FROM isc_member_sync WHERE sync_status = 'synced'")->fetch_assoc()['count'] ?? 0;
$app_sync_count = $conn->query("SELECT COUNT(*) as count FROM isc_application_sync WHERE sync_status = 'synced'")->fetch_assoc()['count'] ?? 0;
$last_member_sync = $conn->query("SELECT MAX(last_synced_at) as last_sync FROM isc_member_sync")->fetch_assoc()['last_sync'] ?? null;
$last_app_sync = $conn->query("SELECT MAX(last_synced_at) as last_sync FROM isc_application_sync")->fetch_assoc()['last_sync'] ?? null;

// Check ISC database connection
$isc_connected = false;
if (isset($isc_conn) && $isc_conn !== null) {
    $isc_connected = true;
    $isc_member_count = $isc_conn->query("SELECT COUNT(*) as count FROM tbl_members")->fetch_assoc()['count'] ?? 0;
    $isc_app_count = $isc_conn->query("SELECT COUNT(*) as count FROM tbl_applications")->fetch_assoc()['count'] ?? 0;
} else {
    $isc_member_count = 0;
    $isc_app_count = 0;
}
?>

<div class="admin-container">
    <div class="container-fluid px-4">
        <div class="mb-4">
            <h1 class="admin-page-title">
                <i class="fas fa-sync-alt"></i>ISC Database Sync
            </h1>
            <p class="admin-page-subtitle">Synchronize data between CampusWear and ISC Student Organization Records databases</p>
        </div>

        <!-- Connection Status -->
        <div class="admin-section mb-4">
            <h5 class="mb-3" style="color: var(--primary-color);">
                <i class="fas fa-plug me-2"></i>Database Connection Status
            </h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="admin-alert <?php echo $isc_connected ? 'alert-success' : 'alert-error'; ?>">
                        <i class="fas fa-<?php echo $isc_connected ? 'check-circle' : 'times-circle'; ?>"></i>
                        <div>
                            <strong>ISC Database</strong>
                            <div class="small"><?php echo $isc_connected ? 'Connected' : 'Not Connected'; ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="admin-alert alert-info">
                        <i class="fas fa-database"></i>
                        <div>
                            <strong>CampusWear Database</strong>
                            <div class="small">Connected</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sync Statistics -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="admin-stat-card">
                    <div class="text-center">
                        <div class="admin-icon mb-3 mx-auto">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="mb-1 fw-bold" style="color: var(--primary-color);"><?php echo $isc_member_count; ?></h3>
                        <small class="text-muted" style="font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.75rem;">ISC Members</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="admin-stat-card">
                    <div class="text-center">
                        <div class="admin-icon mb-3 mx-auto">
                            <i class="fas fa-sync"></i>
                        </div>
                        <h3 class="mb-1 fw-bold" style="color: var(--primary-color);"><?php echo $member_sync_count; ?></h3>
                        <small class="text-muted" style="font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.75rem;">Synced Members</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="admin-stat-card">
                    <div class="text-center">
                        <div class="admin-icon mb-3 mx-auto">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="mb-1 fw-bold" style="color: var(--primary-color);"><?php echo $isc_app_count; ?></h3>
                        <small class="text-muted" style="font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.75rem;">ISC Applications</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="admin-stat-card">
                    <div class="text-center">
                        <div class="admin-icon mb-3 mx-auto">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h3 class="mb-1 fw-bold" style="color: var(--primary-color);"><?php echo $app_sync_count; ?></h3>
                        <small class="text-muted" style="font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.75rem;">Synced Applications</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sync Actions -->
        <div class="admin-section mb-4">
            <h5 class="mb-3" style="color: var(--primary-color);">
                <i class="fas fa-cog me-2"></i>Sync Actions
            </h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-4 border rounded-4">
                        <h6 class="fw-bold mb-3">Sync Members</h6>
                        <p class="text-muted small mb-3">Synchronize all ISC members from the external database to CampusWear.</p>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Last sync: <?php echo $last_member_sync ? date('M d, Y H:i', strtotime($last_member_sync)) : 'Never'; ?>
                            </small>
                        </div>
                        <button onclick="syncMembers()" class="admin-btn admin-btn-confirm w-100" <?php echo !$isc_connected ? 'disabled' : ''; ?>>
                            <i class="fas fa-sync me-2"></i>Sync Members Now
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 border rounded-4">
                        <h6 class="fw-bold mb-3">Sync Applications</h6>
                        <p class="text-muted small mb-3">Synchronize all ISC applications from the external database to CampusWear.</p>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Last sync: <?php echo $last_app_sync ? date('M d, Y H:i', strtotime($last_app_sync)) : 'Never'; ?>
                            </small>
                        </div>
                        <button onclick="syncApplications()" class="admin-btn admin-btn-confirm w-100" <?php echo !$isc_connected ? 'disabled' : ''; ?>>
                            <i class="fas fa-sync-alt me-2"></i>Sync Applications Now
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sync Results -->
        <div id="syncResults" class="admin-section" style="display: none;">
            <h5 class="mb-3" style="color: var(--primary-color);">
                <i class="fas fa-info-circle me-2"></i>Sync Results
            </h5>
            <div id="syncResultContent"></div>
        </div>
    </div>
</div>

<script>
function syncMembers() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Syncing...';
    
    fetch('api/isc_sync.php?action=sync_members')
        .then(response => response.json())
        .then(data => {
            showSyncResult(data, 'Members');
            btn.disabled = false;
            btn.innerHTML = originalText;
            // Reload page after 2 seconds to update stats
            setTimeout(() => location.reload(), 2000);
        })
        .catch(error => {
            showSyncResult({status: 'error', message: 'Sync failed: ' + error}, 'Members');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

function syncApplications() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Syncing...';
    
    fetch('api/isc_sync.php?action=sync_applications')
        .then(response => response.json())
        .then(data => {
            showSyncResult(data, 'Applications');
            btn.disabled = false;
            btn.innerHTML = originalText;
            // Reload page after 2 seconds to update stats
            setTimeout(() => location.reload(), 2000);
        })
        .catch(error => {
            showSyncResult({status: 'error', message: 'Sync failed: ' + error}, 'Applications');
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

function showSyncResult(data, type) {
    const resultsDiv = document.getElementById('syncResults');
    const contentDiv = document.getElementById('syncResultContent');
    
    let alertClass = data.status === 'success' ? 'alert-success' : 'alert-error';
    let icon = data.status === 'success' ? 'check-circle' : 'exclamation-circle';
    
    contentDiv.innerHTML = `
        <div class="admin-alert ${alertClass}">
            <i class="fas fa-${icon}"></i>
            <div>
                <strong>${type} Sync ${data.status === 'success' ? 'Completed' : 'Failed'}</strong>
                <div class="small">${data.message || data.status}</div>
            </div>
        </div>
    `;
    
    resultsDiv.style.display = 'block';
    resultsDiv.scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php include 'includes/footer.php'; ?>
