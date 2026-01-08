# ISC Database Integration Guide

## Overview
This integration connects the CampusWear database (`campuswear_db`) with the ISC Student Organization Records database (`db_iscstudentorganizationrecords`) to synchronize member and application data.

## Database Structure

### ISC Database Tables (External)
- `tbl_members` - ISC members
- `tbl_applications` - ISC applications
- `tbl_applicationstatus` - Application status lookup
- `tbl_admin` - ISC admins
- `tbl_events` - ISC events
- `tbl_feedback` - Member feedback
- `tbl_newsletter` - Newsletter subscriptions

### CampusWear Tables (Internal)
- `isc_members` - ISC members (synced)
- `isc_applications` - ISC applications (synced)
- `isc_member_sync` - Sync tracking for members
- `isc_application_sync` - Sync tracking for applications

## Integration Features

### 1. Automatic Member Lookup
- When checking ISC membership, system checks both databases
- If member found in ISC DB but not in CampusWear, automatically syncs
- Email is used as the primary key for matching

### 2. Application Synchronization
- Applications from ISC DB are synced to CampusWear
- Status mapping: Pending → pending, Approved → approved, Rejected → rejected
- Only syncs applications for users that exist in CampusWear

### 3. Real-time Sync
- Members are synced on-demand when checking membership
- Applications can be manually synced via admin API

## Installation

### Step 1: Run Integration SQL
```sql
source database_isc_integration_full.sql
```

### Step 2: Configure Database Connection
Edit `config/database_isc.php` with your ISC database credentials:
```php
$isc_host = "localhost:3308";
$isc_user = "root";
$isc_pass = "";
$isc_dbname = "db_iscstudentorganizationrecords";
```

### Step 3: Verify Connection
The system will automatically attempt to connect to the ISC database. If connection fails, the system will continue to work using only the CampusWear database.

## API Endpoints

### Sync Members
```
GET /api/isc_sync.php?action=sync_members
```
Syncs all members from ISC database to CampusWear.

### Sync Applications
```
GET /api/isc_sync.php?action=sync_applications
```
Syncs all applications from ISC database to CampusWear.

### Get Sync Status
```
GET /api/isc_sync.php?action=sync_status
```
Returns current sync status and statistics.

## Data Mapping

### Member Mapping
| ISC DB | CampusWear | Notes |
|--------|------------|-------|
| `mbID` | `isc_member_id` | Reference ID |
| `mbEmail` | `email` | Primary key |
| `mbFname + mbLname` | `name` | Concatenated |
| - | `status` | Always 'active' for synced members |

### Application Mapping
| ISC DB | CampusWear | Notes |
|--------|------------|-------|
| `apID` | `isc_application_id` | Reference ID |
| `apEmail` | `email` | Used to find user |
| `apFname + apLname` | `full_name` | Concatenated |
| `apStatusDesc` | `status` | Mapped: Pending→pending, Approved→approved, Rejected→rejected |

## Usage in Code

### Check ISC Membership
```php
require_once 'config/database_isc.php';
$member = getISCMemberByEmail($email, $conn, $isc_conn);
if ($member) {
    // User is ISC member
}
```

### Sync Application
```php
require_once 'config/database_isc.php';
$synced = syncISCApplication($application_id, $conn, $isc_conn);
```

## Automatic Features

### On-Demand Member Sync
When a user checks their ISC membership:
1. System checks CampusWear `isc_members` table
2. If not found, checks ISC `tbl_members` table
3. If found in ISC DB, automatically syncs to CampusWear
4. Returns member data

### Discount Verification
The PayPal payment verification automatically checks both databases when verifying ISC membership for discounts.

## Admin Functions

### Manual Sync
Admins can manually trigger syncs via:
- API endpoint: `/api/isc_sync.php?action=sync_members`
- API endpoint: `/api/isc_sync.php?action=sync_applications`

### Sync Status
Check sync status via:
- API endpoint: `/api/isc_sync.php?action=sync_status`

## Error Handling

- If ISC database is unavailable, system continues using CampusWear database only
- Sync errors are logged but don't break the application
- Failed syncs are marked in sync tracking tables

## Maintenance

### Regular Syncs
Recommended to run syncs:
- Daily for members (if new members added frequently)
- After application status changes in ISC DB
- Before major operations requiring up-to-date member data

### Monitoring
Check sync status regularly:
```sql
SELECT sync_status, COUNT(*) as count 
FROM isc_member_sync 
GROUP BY sync_status;

SELECT sync_status, COUNT(*) as count 
FROM isc_application_sync 
GROUP BY sync_status;
```

## Troubleshooting

### Connection Issues
- Verify ISC database credentials in `config/database_isc.php`
- Check database server is running
- Verify database name is correct: `db_iscstudentorganizationrecords`

### Sync Issues
- Check sync tracking tables for error status
- Verify email addresses match between databases
- Ensure users exist in CampusWear before syncing applications

### Data Mismatches
- Email addresses must match exactly (case-sensitive)
- Check for whitespace in email fields
- Verify character encoding (utf8mb4)

## Security Notes

- ISC database connection uses same credentials as CampusWear
- Sync operations require admin authentication
- Email addresses are sanitized before queries
- Prepared statements used where possible

## Future Enhancements

- Automatic scheduled syncs via cron job
- Two-way sync (CampusWear → ISC DB)
- Event attendance integration
- Newsletter subscription sync
- Feedback synchronization
