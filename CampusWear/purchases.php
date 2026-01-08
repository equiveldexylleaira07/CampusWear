<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';
$username = $_SESSION['user'];

// CREATE: Save purchase
if ($action === 'save') {
    $merch_id = intval($_POST['merch_id']);
    $quantity = intval($_POST['quantity']);
    $shipping_address = $conn->real_escape_string($_POST['shipping_address'] ?? '');
    
    // Get merchandise details
    $merch = $conn->query("SELECT m.*, o.name as org_name 
                          FROM merchandise m 
                          JOIN organizations o ON m.org_id = o.id 
                          WHERE m.id = $merch_id")->fetch_assoc();
    
    if (!$merch) {
        echo json_encode(['status' => 'error', 'message' => 'Merchandise not found']);
        exit;
    }
    
    $price = floatval($merch['price']);
    $total_amount = $price * $quantity;
    
    $sql = "INSERT INTO purchases (username, merch_id, merch_name, org_name, quantity, price, total_amount, shipping_address, payment_status) 
            VALUES ('$username', $merch_id, '" . $conn->real_escape_string($merch['name']) . "', 
                    '" . $conn->real_escape_string($merch['org_name']) . "', $quantity, $price, $total_amount, 
                    '$shipping_address', 'completed')";
    
    if ($conn->query($sql)) {
        // Update stock
        $conn->query("UPDATE merchandise SET stock = stock - $quantity WHERE id = $merch_id");
        echo json_encode(['status' => 'success', 'message' => 'Purchase completed']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
    exit;
}

// READ: Get purchase history
if ($action === 'list') {
    $result = $conn->query("SELECT * FROM purchases WHERE username = '$username' ORDER BY created_at DESC");
    $purchases = [];
    
    while ($row = $result->fetch_assoc()) {
        $purchases[] = $row;
    }
    
    echo json_encode(['status' => 'success', 'data' => $purchases]);
    exit;
}

// DELETE: Delete purchase
if ($action === 'delete') {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM purchases WHERE id = $id AND username = '$username'";
    
    if ($conn->query($sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Purchase removed']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>
