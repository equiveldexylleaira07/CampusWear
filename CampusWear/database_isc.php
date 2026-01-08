<?php
// ISC Database Configuration - External ISC Student Organization Records Database
$isc_host = "localhost:3308";
$isc_user = "root";
$isc_pass = "";
// Ensure this name matches exactly what is in your phpMyAdmin
$isc_db_name = "db_iscstudentorganizationrecords"; 

// Create the connection using the correct variables defined above
$isc_conn = new mysqli($isc_host, $isc_user, $isc_pass, $isc_db_name);

// Check connection
if ($isc_conn->connect_error) {
    // Log error but don't die - allow system to work without ISC DB
    error_log("ISC Database connection failed: " . $isc_conn->connect_error);
    $isc_conn = null;
} else {
    $isc_conn->set_charset("utf8mb4");
}
// Function to get ISC member by email (checks both databases)
function getISCMemberByEmail($email, $campuswear_conn, $isc_conn = null)
{
    // First check CampusWear database
    $result = $campuswear_conn->query("SELECT * FROM isc_members WHERE email = '" . $campuswear_conn->real_escape_string($email) . "' AND status = 'active'");

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }

    // If not found, check ISC database
    if ($isc_conn && !$isc_conn->connect_error) {
        $isc_result = $isc_conn->query("SELECT * FROM tbl_members WHERE mbEmail = '" . $isc_conn->real_escape_string($email) . "'");

        if ($isc_result && $isc_result->num_rows > 0) {
            $isc_member = $isc_result->fetch_assoc();

            // Sync to CampusWear database
            $name = trim($isc_member['mbFname'] . ' ' . $isc_member['mbLname']);
            $sync_sql = "INSERT INTO isc_members (isc_member_id, email, name, status, isc_synced_at) 
                        VALUES (" . intval($isc_member['mbID']) . ", 
                                '" . $campuswear_conn->real_escape_string($isc_member['mbEmail']) . "', 
                                '" . $campuswear_conn->real_escape_string($name) . "', 
                                'active', NOW())
                        ON DUPLICATE KEY UPDATE 
                            isc_member_id = " . intval($isc_member['mbID']) . ",
                            status = 'active',
                            isc_synced_at = NOW()";

            $campuswear_conn->query($sync_sql);

            // Return the synced member
            $result = $campuswear_conn->query("SELECT * FROM isc_members WHERE email = '" . $campuswear_conn->real_escape_string($email) . "'");
            if ($result && $result->num_rows > 0) {
                return $result->fetch_assoc();
            }
        }
    }

    return null;
}

/**
 * Sync ISC application from external database
 * @param int $application_id Application ID from ISC database
 * @param mysqli $campuswear_conn CampusWear database connection
 * @param mysqli $isc_conn ISC database connection
 * @return bool True if sync successful, false otherwise
 */
function syncISCApplication($application_id, $campuswear_conn, $isc_conn)
{
    if (!$isc_conn || $isc_conn->connect_error) {
        return false;
    }

    $isc_result = $isc_conn->query("SELECT a.*, s.apStatusDesc 
                                    FROM tbl_applications a 
                                    LEFT JOIN tbl_applicationstatus s ON a.apStatusID = s.apStatusID 
                                    WHERE a.apID = " . intval($application_id));

    if ($isc_result && $isc_result->num_rows > 0) {
        $isc_app = $isc_result->fetch_assoc();

        // Find user by email
        $user_result = $campuswear_conn->query("SELECT id, username FROM users WHERE email = '" . $campuswear_conn->real_escape_string($isc_app['apEmail']) . "'");

        if ($user_result && $user_result->num_rows > 0) {
            $user = $user_result->fetch_assoc();

            // Map status
            $status = 'pending';
            if (isset($isc_app['apStatusDesc'])) {
                $status = strtolower($isc_app['apStatusDesc']);
                if ($status === 'approved')
                    $status = 'approved';
                elseif ($status === 'rejected')
                    $status = 'rejected';
                else
                    $status = 'pending';
            }

            $full_name = trim($isc_app['apFname'] . ' ' . $isc_app['apLname']);

            $sync_sql = "INSERT INTO isc_applications (
                            user_id, username, email, full_name, isc_application_id, status, isc_synced_at
                        ) VALUES (
                            " . intval($user['id']) . ",
                            '" . $campuswear_conn->real_escape_string($user['username']) . "',
                            '" . $campuswear_conn->real_escape_string($isc_app['apEmail']) . "',
                            '" . $campuswear_conn->real_escape_string($full_name) . "',
                            " . intval($isc_app['apID']) . ",
                            '" . $status . "',
                            NOW()
                        )
                        ON DUPLICATE KEY UPDATE
                            status = '" . $status . "',
                            isc_application_id = " . intval($isc_app['apID']) . ",
                            isc_synced_at = NOW()";

            return $campuswear_conn->query($sync_sql);
        }
    }

    return false;
}

?>