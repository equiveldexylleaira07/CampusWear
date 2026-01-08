<?php
require_once 'config/config.php';

if (isset($_SESSION['user']) && isset($_SESSION['role'])) {
    $userRole = strtolower(trim($_SESSION['role']));
    if ($userRole === 'admin') {
        header('Location: admin_dashboard.php');
        exit;
    }
}

$pageTitle = 'Home';
include 'includes/header.php';
include 'includes/navbar.php';

$orgs = $conn->query("SELECT * FROM organizations ORDER BY type, name")->fetch_all(MYSQLI_ASSOC);

$merchandise = $conn->query("SELECT m.*, o.name as org_name, o.type as org_type 
                            FROM merchandise m 
                            JOIN organizations o ON m.org_id = o.id 
                            ORDER BY o.name, m.name")->fetch_all(MYSQLI_ASSOC);

$showISCBanner = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['email'])) {
    require_once __DIR__ . '/config/database_isc.php';
    $member = getISCMemberByEmail($_SESSION['email'], $conn, $isc_conn ?? null);
    $showISCBanner = ($member === null);
} else {
    $showISCBanner = true;
}
?>

<main class="container py-5">
    <!-- ISC Application Banner for Non-ISC Members -->
    <?php if ($showISCBanner): ?>
    <div class="row justify-content-center mb-4">
        <div class="col-lg-10">
            <div class="alert alert-info border-0 shadow-sm rounded-4 p-4" style="background: linear-gradient(135deg, #8B0000 0%, #A52A2A 100%); color: white;">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div class="mb-2 mb-md-0">
                        <h5 class="mb-2 fw-bold"><i class="fas fa-id-card me-2"></i>Join ISC and Get 10% Off!</h5>
                        <p class="mb-0 opacity-90">Apply for ISC membership to enjoy exclusive discounts on ISC merchandise and access to special events.</p>
                    </div>
                    <div>
                        <?php if (isset($_SESSION['user'])): ?>
                            <a href="isc_application.php" class="btn btn-light rounded-pill px-4 fw-bold me-2">
                                <i class="fas fa-file-alt me-2"></i>Apply Now
                            </a>
                        <?php else: ?>
                            <a href="auth.php" class="btn btn-light rounded-pill px-4 fw-bold me-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="search-container">
                <i class="fas fa-search text-muted me-2"></i>
                <input type="text" id="merchSearch" onkeyup="filterMerchandise()" placeholder="Search merchandise...">
                <div class="filter-box border-start ps-3 ms-2">
                    <select onchange="applyCategory(this.value)" class="cat-select">
                        <option value="all">All Organizations</option>
                        <optgroup label="Academic">
                            <?php foreach ($orgs as $org): ?>
                                <?php if ($org['type'] === 'academic'): ?>
                                    <option value="<?php echo htmlspecialchars($org['name']); ?>"><?php echo htmlspecialchars($org['name']); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Non-Academic">
                            <?php foreach ($orgs as $org): ?>
                                <?php if ($org['type'] === 'non-academic'): ?>
                                    <option value="<?php echo htmlspecialchars($org['name']); ?>"><?php echo htmlspecialchars($org['name']); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="ISC">
                            <?php foreach ($orgs as $org): ?>
                                <?php if ($org['type'] === 'isc'): ?>
                                    <option value="<?php echo htmlspecialchars($org['name']); ?>"><?php echo htmlspecialchars($org['name']); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
            </div>

            <?php if (isset($_SESSION['user'])): ?>
                <div class="user-nav-pills">
                    <div onclick="applyCategory('all')" class="pill-btn active">All Items</div>
                    <div onclick="applyCategory('academic')" class="pill-btn">Academic</div>
                    <div onclick="applyCategory('non-academic')" class="pill-btn">Non-Academic</div>
                    <div onclick="applyCategory('isc')" class="pill-btn">ISC</div>
                    <div onclick="applyCategory('fav')" class="pill-btn pill-fav"><i class="fas fa-star me-1"></i> Favorites</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="merchGrid" class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 mb-5">
        <?php foreach ($merchandise as $merch): ?>
            <div class="col merch-item" 
                 data-category="<?php echo htmlspecialchars($merch['org_name']); ?>" 
                 data-type="<?php echo htmlspecialchars($merch['org_type']); ?>"
                 data-fav="false"
                 data-merch-id="<?php echo $merch['id']; ?>">
                <div class="merch-card p-4">
                    <?php if (isset($_SESSION['user'])): ?>
                        <button onclick="toggleFavorite(<?php echo $merch['id']; ?>, this)" class="star-fav">
                            <i class="fas fa-star"></i>
                        </button>
                    <?php endif; ?>
                    
                    <div class="merch-image mb-3">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    
                    <span class="org-badge <?php echo htmlspecialchars($merch['org_type']); ?>">
                        <?php echo htmlspecialchars($merch['org_name']); ?>
                    </span>
                    
                    <h6 class="fw-bold mb-1 merch-name"><?php echo htmlspecialchars($merch['name']); ?></h6>
                    <p class="text-muted small mb-2"><?php echo htmlspecialchars($merch['description']); ?></p>
                    
                    <div class="mb-2">
                        <?php if ($merch['stock'] > 10): ?>
                            <span class="stock-badge in-stock">In Stock</span>
                        <?php elseif ($merch['stock'] > 0): ?>
                            <span class="stock-badge low-stock">Low Stock (<?php echo $merch['stock']; ?>)</span>
                        <?php else: ?>
                            <span class="stock-badge out-of-stock">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($merch['size']): ?>
                        <p class="small text-muted mb-2"><i class="fas fa-ruler"></i> <?php echo htmlspecialchars($merch['size']); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($merch['color']): ?>
                        <p class="small text-muted mb-3"><i class="fas fa-palette"></i> <?php echo htmlspecialchars($merch['color']); ?></p>
                    <?php endif; ?>
                    
                    <div class="mt-auto">
                        <div class="fw-bold mb-2" style="color: var(--primary-color);">₱<?php echo number_format($merch['price'], 2); ?></div>
                        <?php if (isset($_SESSION['user'])): ?>
                            <?php if ($merch['stock'] > 0): ?>
                                <button onclick="openPurchaseModal(<?php echo $merch['id']; ?>, '<?php echo addslashes($merch['name']); ?>', <?php echo $merch['price']; ?>, <?php echo $merch['stock']; ?>, '<?php echo addslashes($merch['org_name']); ?>')" 
                                        class="btn btn-primary btn-sm w-100 rounded-pill">Buy Now</button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm w-100 rounded-pill" disabled>Out of Stock</button>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="auth.php" class="btn btn-light btn-sm w-100 border rounded-pill">Login to Buy</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <section id="about-section" class="py-5 mt-5 bg-white rounded-5 shadow-sm px-5 border">
        <div class="row">
            <div class="col-md-6 border-end px-4 mb-4 mb-md-0">
                <h2 class="fw-bold mb-4" style="color: var(--primary-color);">Our Mission</h2>
                <p class="lead text-muted" style="font-size: 1.1rem; line-height: 1.8;">
                    To provide high-quality university merchandise that represents our diverse student organizations. 
                    We strive to create a sense of pride and belonging while supporting our campus community through 
                    affordable and stylish merchandise.
                </p>
            </div>
            <div class="col-md-6 px-4">
                <h2 class="fw-bold mb-4" style="color: var(--primary-color);">Our Vision</h2>
                <p class="lead text-muted" style="font-size: 1.1rem; line-height: 1.8;">
                    We envision a campus where every student can proudly wear and display merchandise from their 
                    favorite organizations. CampusWear aims to be the trusted platform connecting students with 
                    quality merchandise that celebrates our university spirit.
                </p>
            </div>
        </div>
    </section>
</main>

<!-- Purchase Modal -->
<div class="modal fade" id="purchaseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">
            <button onclick="closePurchaseModal()" class="btn btn-sm btn-link text-muted text-start mb-3 p-0">← Back</button>
            <h4 class="fw-bold mb-3" id="purchaseMerchName"></h4>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Quantity</label>
                <input type="number" id="purchaseQuantity" class="form-control" min="1" value="1" onchange="updatePurchaseTotal()">
                <small class="text-muted" id="stockInfo"></small>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Pick-up Location</label>
                <div class="form-control-plaintext">COMSOC Office, New Building, 3rd Floor, Room 304</div>
                <input type="hidden" id="pickupLocation" value="COMSOC Office, New Building, 3rd Floor, Room 304">
                <small class="text-muted d-block mt-1" id="pickupEstimate"></small>
            </div>
            
            <div id="iscDiscountSection" class="mb-3 d-none">
                <div id="iscDiscountApplied" class="alert alert-success d-none">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>ISC Member Discount Applied!</strong>
                    <small class="d-block mt-1">You will receive 10% off as an ISC member.</small>
                </div>
                <div id="iscNotMember" class="alert alert-info d-none">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>ISC Member Discount Available</strong>
                    <small class="d-block mt-1">Apply for ISC membership to get 10% off this ISC merchandise. <a href="isc_application.php" target="_blank">Apply now</a>.</small>
                </div>
            </div>
            
            <div class="bg-light p-4 rounded-4 mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <span>Price per item:</span>
                    <strong id="purchasePrice"></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Quantity:</span>
                    <strong id="purchaseQtyDisplay">1</strong>
                </div>
                <div id="discountRow" class="d-flex justify-content-between mb-2 text-success d-none">
                    <span>ISC Discount (10%):</span>
                    <strong id="discountAmount">-₱0.00</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Total Amount:</span>
                    <strong class="h5 mb-0" style="color: var(--primary-color);" id="purchaseTotal"></strong>
                </div>
            </div>
            
            <button id="proceedToPayBtn" onclick="unlockPayPal()" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow mb-3">
                Proceed to Payment
            </button>
            
            <div id="paypal-button-container" class="hidden"></div>
        </div>
    </div>
</div>

<!-- History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: var(--primary-color);">
                <h5 class="modal-title fw-bold">Purchase History</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light" id="histBody" style="max-height: 500px; overflow-y:auto;">
                <?php
                if (isset($_SESSION['user'])) {
                    $user = $_SESSION['user'];
                    $result = $conn->query("SELECT * FROM purchases WHERE username = '$user' ORDER BY created_at DESC");
                    
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '
                            <div class="history-card" id="card-' . $row['id'] . '">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="fw-bold mb-0" style="color: var(--primary-color);">' . htmlspecialchars($row['merch_name']) . '</h5>
                                        <span class="badge bg-light mt-1" style="color: var(--primary-color);">' . htmlspecialchars($row['org_name']) . '</span>
                                        <p class="small text-muted mb-0 mt-1">Quantity: ' . $row['quantity'] . '</p>
                                    </div>
                                    <div class="text-end">
                                        <h4 class="fw-bold mb-0">₱' . number_format($row['total_amount'], 2) . '</h4>
                                        <button class="btn btn-sm text-danger" onclick="deleteHistory(' . $row['id'] . ')">
                                            <i class="fas fa-trash-alt"></i> Remove
                                        </button>
                                    </div>
                                </div>
                                <div class="row g-2 border-top pt-3 mt-2 small text-muted">
                                    <div class="col-12"><strong>Shipping Address:</strong><br>' . htmlspecialchars($row['shipping_address']) . '</div>
                                    <div class="col-6"><strong>Date:</strong><br>' . date("M d, Y", strtotime($row['created_at'])) . '</div>
                                    <div class="col-6"><strong>Status:</strong><br><span class="badge bg-success">' . ucfirst($row['payment_status']) . '</span></div>
                                </div>
                            </div>';
                        }
                    } else {
                        echo '<div class="text-center py-5 text-muted">No purchases found.</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- AI Chat Window -->
<button onclick="toggleAI()" style="position:fixed; bottom:30px; right:30px; width:65px; height:65px; border-radius:50%; background:var(--primary-color); color:white; border:none; z-index:9000; box-shadow: 0 8px 20px rgba(139, 0, 0, 0.4);">
    <i class="fas fa-robot fa-lg"></i>
</button>
<div id="aiWindow">
    <div class="text-white p-3 d-flex justify-content-between align-items-center" style="background: var(--primary-color);">
        <strong><i class="fas fa-headset me-2"></i>CampusWear Assistant</strong>
        <i class="fas fa-times" onclick="toggleAI()" style="cursor:pointer"></i>
    </div>
    <div id="chatContent">
        <div class="bg-white p-3 rounded-4 border small shadow-sm mb-2">
            Hello! I'm your CampusWear assistant. Ask me about merchandise, organizations, prices, or availability!
        </div>
    </div>
    <div class="p-3 border-top bg-white d-flex gap-2">
        <input type="text" id="aiInput" class="form-control rounded-pill border-0 bg-light" 
               placeholder="Ask about merchandise..." onkeypress="if(event.key==='Enter')askAI()">
        <button onclick="askAI()" class="btn btn-primary rounded-circle"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    const merchandiseData = <?php echo json_encode($merchandise); ?>;
    const userEmail = '<?php echo isset($_SESSION["email"]) ? addslashes($_SESSION["email"]) : ""; ?>';
    let currentPurchaseData = {};
    let currentPriceNumeric = 0;
    
    <?php if (isset($_SESSION['user'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof loadFavorites === 'function') {
            loadFavorites();
        }
    });
    <?php endif; ?>
</script>
<script src="assets/js/ai-assistant.js"></script>