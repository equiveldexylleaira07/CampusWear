<?php
$isc_host = "localhost:3308";
$isc_user = "root";
$isc_pass = "";
$isc_dbname = "db_iscstudentorganizationrecords";

$isc_conn = null;

try {
    $temp_conn = @new mysqli($isc_host, $isc_user, $isc_pass);
    
    if ($temp_conn->connect_error) {
        error_log("ISC Database server connection failed: " . $temp_conn->connect_error);
        $temp_conn = null;
    } else {
        $db_check = $temp_conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$isc_dbname'");
        
        if ($db_check && $db_check->num_rows > 0) {
            try {
                $isc_conn = @new mysqli($isc_host, $isc_user, $isc_pass, $isc_dbname);
                
                if ($isc_conn && $isc_conn->connect_error) {
                    error_log("ISC Database connection failed: " . $isc_conn->connect_error);
                    $isc_conn = null;
                } elseif ($isc_conn) {
                    $isc_conn->set_charset("utf8mb4");
                } else {
                    error_log("ISC Database connection failed: Unable to create connection");
                    $isc_conn = null;
                }
            } catch (mysqli_sql_exception $e) {
                error_log("ISC Database connection exception: " . $e->getMessage());
                $isc_conn = null;
            }
        } else {
            error_log("ISC Database '$isc_dbname' does not exist. System will work without ISC integration.");
            $isc_conn = null;
        }
        
        $temp_conn->close();
    }
} catch (Exception $e) {
    error_log("ISC Database connection exception: " . $e->getMessage());
    $isc_conn = null;
}

function getISCMemberByEmail($email, $campuswear_conn, $isc_conn = null) {
    $result = $campuswear_conn->query("SELECT * FROM isc_members WHERE email = '" . $campuswear_conn->real_escape_string($email) . "' AND status = 'active'");
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    if ($isc_conn !== null) {
        $isc_result = $isc_conn->query("SELECT * FROM tbl_members WHERE mbEmail = '" . $isc_conn->real_escape_string($email) . "'");
        
        if ($isc_result && $isc_result->num_rows > 0) {
            $isc_member = $isc_result->fetch_assoc();
            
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
            
            $result = $campuswear_conn->query("SELECT * FROM isc_members WHERE email = '" . $campuswear_conn->real_escape_string($email) . "'");
            if ($result && $result->num_rows > 0) {
                return $result->fetch_assoc();
            }
        }
    }
    
    return null;
}

function syncISCApplication($application_id, $campuswear_conn, $isc_conn) {
    if ($isc_conn === null) {
        return false;
    }
    
    $isc_result = $isc_conn->query("SELECT a.*, s.apStatusDesc 
                                    FROM tbl_applications a 
                                    LEFT JOIN tbl_applicationstatus s ON a.apStatusID = s.apStatusID 
                                    WHERE a.apID = " . intval($application_id));
    
    if ($isc_result && $isc_result->num_rows > 0) {
        $isc_app = $isc_result->fetch_assoc();
        
        $user_result = $campuswear_conn->query("SELECT id, username FROM users WHERE email = '" . $campuswear_conn->real_escape_string($isc_app['apEmail']) . "'");
        
        if ($user_result && $user_result->num_rows > 0) {
            $user = $user_result->fetch_assoc();
            
            $status = 'pending';
            if (isset($isc_app['apStatusDesc'])) {
                $status = strtolower($isc_app['apStatusDesc']);
                if ($status === 'approved') $status = 'approved';
                elseif ($status === 'rejected') $status = 'rejected';
                else $status = 'pending';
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
