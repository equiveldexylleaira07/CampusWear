<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

// Verify and save PayPal payment
if ($action === 'verify') {
    $order_id = $_POST['orderID'] ?? '';
    $merch_id = intval($_POST['merch_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $shipping_address = $conn->real_escape_string($_POST['shipping_address'] ?? '');
    $total_amount = floatval($_POST['total_amount'] ?? 0);
    $discount = floatval($_POST['discount'] ?? 0);
    
    if (empty($order_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Order ID required']);
        exit;
    }
    
    // Get merchandise details
    $merch = $conn->query("SELECT m.*, o.name as org_name 
                          FROM merchandise m 
                          JOIN organizations o ON m.org_id = o.id 
                          WHERE m.id = $merch_id")->fetch_assoc();
    
    if (!$merch) {
        echo json_encode(['status' => 'error', 'message' => 'Merchandise not found']);
        exit;
    }
    
    // Check stock
    if ($merch['stock'] < $quantity) {
        echo json_encode(['status' => 'error', 'message' => 'Insufficient stock']);
        exit;
    }
    
    $username = $_SESSION['user'];
    $user_email = $_SESSION['email'] ?? '';
    $price = floatval($merch['price']);
    
    // Server-side ISC membership verification if discount is applied
    if ($discount > 0) {
        // Verify discount is only for ISC merchandise
        if (strtolower($merch['org_name']) !== 'isc') {
            echo json_encode(['status' => 'error', 'message' => 'ISC discount can only be applied to ISC merchandise']);
            exit;
        }
        
        // Verify user is actually an ISC member
        if (empty($user_email)) {
            // Try to get email from database
            $userResult = $conn->query("SELECT email FROM users WHERE id = " . intval($_SESSION['user_id']));
            if ($userResult && $userResult->num_rows > 0) {
                $user_email = $userResult->fetch_assoc()['email'];
            }
        }
        
        if (!empty($user_email)) {
            // Check both databases for ISC membership
            require_once __DIR__ . '/../config/database_isc.php';
            $member = getISCMemberByEmail($user_email, $conn, $isc_conn ?? null);
            
            if (!$member) {
                // User is not an ISC member - reject discount
                echo json_encode(['status' => 'error', 'message' => 'ISC membership verification failed. You must be an active ISC member to use this discount.']);
                exit;
            }
        } else {
            // Cannot verify membership without email
            echo json_encode(['status' => 'error', 'message' => 'Unable to verify ISC membership. Please contact support.']);
            exit;
        }
        
        // Verify discount amount is correct (10% of subtotal)
        $subtotal = $price * $quantity;
        $expected_discount = $subtotal * 0.10;
        if (abs($discount - $expected_discount) > 0.01) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid discount amount']);
            exit;
        }
    }
    
    $calculated_total = ($price * $quantity) - $discount;
    
    // Verify amount matches (with small tolerance for floating point)
    if (abs($calculated_total - $total_amount) > 0.01) {
        echo json_encode(['status' => 'error', 'message' => 'Amount mismatch']);
        exit;
    }
    
    // Get PayPal order details (in production, verify with PayPal API)
    // For now, we'll trust the client but store the order ID for verification
    $transaction_id = 'PAYPAL_' . time() . '_' . uniqid();
    
    // Insert purchase with PayPal details
    $sql = "INSERT INTO purchases (username, merch_id, merch_name, org_name, quantity, price, total_amount, shipping_address, payment_status, paypal_order_id, paypal_transaction_id, payment_method) 
            VALUES ('$username', $merch_id, '" . $conn->real_escape_string($merch['name']) . "', 
                    '" . $conn->real_escape_string($merch['org_name']) . "', $quantity, $price, $total_amount, 
                    '$shipping_address', 'completed', '$order_id', '$transaction_id', 'paypal')";
    
    if ($conn->query($sql)) {
        // Update stock
        $conn->query("UPDATE merchandise SET stock = stock - $quantity WHERE id = $merch_id");
        
        echo json_encode([
            'status' => 'success', 
            'message' => 'Purchase completed successfully',
            'transaction_id' => $transaction_id,
            'order_id' => $order_id
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    }
    exit;
}

// Get payment status
if ($action === 'status') {
    $order_id = $_GET['order_id'] ?? '';
    
    if (empty($order_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Order ID required']);
        exit;
    }
    
    $result = $conn->query("SELECT * FROM purchases WHERE paypal_order_id = '$order_id' AND username = '" . $_SESSION['user'] . "'");
    
    if ($result->num_rows > 0) {
        $purchase = $result->fetch_assoc();
        echo json_encode(['status' => 'success', 'data' => $purchase]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>
