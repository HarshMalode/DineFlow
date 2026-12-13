
<?php
session_start();

require_once "../db.php";

// 1. Get QR token from the scanned URL
$token = $_GET['token'] ?? '';

// 2. Validate token format (64 hexadecimal characters)
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    die("Invalid QR code.");
}

// 3. Find the table associated with this QR token
$sql = "SELECT
            rt.id AS table_id,
            rt.hotel_id,
            rt.table_number,
            rt.status AS table_status,
            h.hotel_name
        FROM restaurant_tables rt
        INNER JOIN hotels h ON rt.hotel_id = h.id
        WHERE rt.qr_token = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to process QR code.");
}

$stmt->bind_param("s", $token);
$stmt->execute();

$result = $stmt->get_result();
$table = $result->fetch_assoc();

$stmt->close();

// 4. Check whether the QR code exists
if (!$table) {
    die("This QR code is invalid or no longer available.");
}

// 5. Allow only active restaurant tables
if ($table['table_status'] !== 'Active') {
    die("This restaurant table is currently inactive.");
}

// 6. Prevent admin and manager accounts from entering customer ordering
if (isset($_SESSION['role'])) {

    if ($_SESSION['role'] === 'admin') {
        unset($_SESSION['pending_qr_token']);
        header("Location: ../Admin/admin_dashboard.php");
        exit;
    }

    if ($_SESSION['role'] === 'manager') {
        unset($_SESSION['pending_qr_token']);
        header("Location: ../hotel_manager/manager_dashboard.php");
        exit;
    }
}

// 7. Save the validated QR token for the login process
$_SESSION['pending_qr_token'] = $token;

// 8. If the customer is already logged in, open the selected hotel's menu
if (isset($_SESSION['user_id'])) {

    $_SESSION['qr_hotel_id'] = $table['hotel_id'];
    $_SESSION['qr_table_id'] = $table['table_id'];
    $_SESSION['qr_table_number'] = $table['table_number'];

    header("Location: menu.php?hotel_id=" . urlencode($table['hotel_id']));
    exit;
}

// 9. Otherwise, redirect to the existing login page
header("Location: ../login.php");
exit;
?>
