<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

// Check if user is ISC member (checks both databases)
if ($action === 'check_member') {
    $email = $_GET['email'] ?? '';
    
    if (empty($email)) {
        echo json_encode(['status' => 'error', 'message' => 'Email required']);
        exit;
    }
    
    // Use integrated function that checks both databases
    $member = getISCMemberByEmail($email, $conn, $isc_conn ?? null);
    
    if ($member) {
        echo json_encode([
            'status' => 'success',
            'is_member' => true,
            'member' => $member
        ]);
    } else {
        echo json_encode([
            'status' => 'success',
            'is_member' => false
        ]);
    }
    exit;
}

// Submit ISC application
if ($action === 'submit_application') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['user'];

    $email_raw = trim($_POST['email'] ?? '');
    $full_name_raw = trim($_POST['full_name'] ?? '');
    $reason_raw = trim($_POST['reason'] ?? '');

    if ($full_name_raw === '' || $email_raw === '' || $reason_raw === '') {
        echo json_encode(['status' => 'error', 'message' => 'Full name, email, and reason are required.']);
        exit;
    }

    if (!filter_var($email_raw, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
        exit;
    }

    $email = $conn->real_escape_string($email_raw);
    $student_id = $conn->real_escape_string($_POST['student_id'] ?? '');
    $full_name = $conn->real_escape_string($full_name_raw);
    $course = $conn->real_escape_string($_POST['course'] ?? '');
    $year_level = $conn->real_escape_string($_POST['year_level'] ?? '');
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $reason = $conn->real_escape_string($reason_raw);
    
    // Check if already applied
    $check = $conn->query("SELECT id FROM isc_applications WHERE user_id = $user_id AND status IN ('pending', 'under_review')");
    if ($check->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'You already have a pending application']);
        exit;
    }
    
    $sql = "INSERT INTO isc_applications (user_id, username, email, student_id, full_name, course, year_level, phone, reason) 
            VALUES ($user_id, '$username', '$email', '$student_id', '$full_name', '$course', '$year_level', '$phone', '$reason')";
    
    if ($conn->query($sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Application submitted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
    exit;
}

// Get user's application status
if ($action === 'application_status') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $result = $conn->query("SELECT * FROM isc_applications WHERE user_id = $user_id ORDER BY submitted_at DESC LIMIT 1");
    
    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'success', 'data' => $result->fetch_assoc()]);
    } else {
        echo json_encode(['status' => 'success', 'data' => null]);
    }
    exit;
}

// Get discount for ISC members
if ($action === 'get_discount') {
    $email = $_GET['email'] ?? '';
    
    if (empty($email)) {
        echo json_encode(['status' => 'error', 'message' => 'Email required']);
        exit;
    }
    
    // Check if member (checks both databases)
    $member = getISCMemberByEmail($email, $conn, $isc_conn ?? null);
    
    if ($member) {
        $discount = $conn->query("SELECT * FROM discounts WHERE type = 'isc_member' AND is_active = TRUE LIMIT 1")->fetch_assoc();
        if ($discount) {
            echo json_encode([
                'status' => 'success',
                'has_discount' => true,
                'discount' => $discount
            ]);
        } else {
            echo json_encode(['status' => 'success', 'has_discount' => false]);
        }
    } else {
        echo json_encode(['status' => 'success', 'has_discount' => false]);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>
