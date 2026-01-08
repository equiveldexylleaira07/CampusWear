<?php
// Debug script to check admin role
require_once 'config/config.php';

echo "<h2>Admin Role Check Debug</h2>";

if (!isset($_SESSION['user'])) {
    echo "<p style='color:red;'>User is not logged in.</p>";
    echo "<p><a href='auth.php'>Go to Login</a></p>";
    exit;
}

echo "<p><strong>Session Data:</strong></p>";
echo "<pre>";
echo "Username: " . ($_SESSION['user'] ?? 'NOT SET') . "\n";
echo "User ID: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "Role (raw): " . ($_SESSION['role'] ?? 'NOT SET') . "\n";
echo "Role (lowercase): " . strtolower(trim($_SESSION['role'] ?? 'user')) . "\n";
echo "Email: " . ($_SESSION['email'] ?? 'NOT SET') . "\n";
echo "</pre>";

// Check database
$user_id = $_SESSION['user_id'] ?? 0;
if ($user_id > 0) {
    $result = $conn->query("SELECT id, username, email, role FROM users WHERE id = $user_id");
    if ($result && $result->num_rows > 0) {
        $dbUser = $result->fetch_assoc();
        echo "<p><strong>Database Data:</strong></p>";
        echo "<pre>";
        echo "ID: " . $dbUser['id'] . "\n";
        echo "Username: " . $dbUser['username'] . "\n";
        echo "Email: " . $dbUser['email'] . "\n";
        echo "Role (raw): " . $dbUser['role'] . "\n";
        echo "Role (lowercase): " . strtolower(trim($dbUser['role'])) . "\n";
        echo "</pre>";
        
        $dbRole = strtolower(trim($dbUser['role']));
        $sessionRole = strtolower(trim($_SESSION['role'] ?? 'user'));
        
        echo "<p><strong>Role Comparison:</strong></p>";
        echo "<pre>";
        echo "Database role === 'admin': " . ($dbRole === 'admin' ? 'YES' : 'NO') . "\n";
        echo "Session role === 'admin': " . ($sessionRole === 'admin' ? 'YES' : 'NO') . "\n";
        echo "</pre>";
        
        if ($dbRole === 'admin') {
            echo "<p style='color:green; font-weight:bold;'>✓ User IS an admin in database</p>";
            echo "<p><a href='admin_dashboard.php'>Go to Admin Dashboard</a></p>";
        } else {
            echo "<p style='color:red; font-weight:bold;'>✗ User is NOT an admin in database</p>";
            echo "<p>To make this user an admin, run:</p>";
            echo "<pre>UPDATE users SET role = 'admin' WHERE id = " . $user_id . ";</pre>";
        }
    }
}

echo "<hr>";
echo "<p><a href='index.php'>Go to Homepage</a> | <a href='logout.php'>Logout</a></p>";
?>
