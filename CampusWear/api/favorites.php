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

// Toggle favorite
if ($action === 'toggle') {
    $merch_id = intval($_POST['merch_id']);
    
    // Check if already favorited
    $check = $conn->query("SELECT id FROM favorites WHERE username = '$username' AND merch_id = $merch_id");
    
    if ($check->num_rows > 0) {
        // Remove favorite
        $conn->query("DELETE FROM favorites WHERE username = '$username' AND merch_id = $merch_id");
        echo json_encode(['status' => 'success', 'favorited' => false]);
    } else {
        // Add favorite
        $conn->query("INSERT INTO favorites (username, merch_id) VALUES ('$username', $merch_id)");
        echo json_encode(['status' => 'success', 'favorited' => true]);
    }
    exit;
}

// Get user favorites
if ($action === 'list') {
    $result = $conn->query("SELECT m.*, o.name as org_name, o.type as org_type 
                            FROM favorites f 
                            JOIN merchandise m ON f.merch_id = m.id 
                            JOIN organizations o ON m.org_id = o.id 
                            WHERE f.username = '$username' 
                            ORDER BY f.created_at DESC");
    
    $favorites = [];
    while ($row = $result->fetch_assoc()) {
        $favorites[] = $row;
    }
    
    echo json_encode(['status' => 'success', 'data' => $favorites]);
    exit;
}

// Check if merchandise is favorited
if ($action === 'check') {
    $merch_id = intval($_GET['merch_id']);
    $result = $conn->query("SELECT id FROM favorites WHERE username = '$username' AND merch_id = $merch_id");
    echo json_encode(['status' => 'success', 'favorited' => $result->num_rows > 0]);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>
