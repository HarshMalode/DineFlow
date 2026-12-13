
<?php
session_start();
include '../db.php';

// Manager authentication
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    header("Location: manager_login.php");
    exit;
}

if (!isset($_SESSION['hotel_id'])) {
    die("No hotel assigned to this manager!");
}

$hotel_id = (int) $_SESSION['hotel_id'];

// CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";
$message_type = "success";

// Add a new restaurant table
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_table'])) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please refresh the page.");
    }

    $table_number = trim($_POST['table_number'] ?? '');
$seating_capacity = (int)($_POST['seating_capacity'] ?? 4);

if ($table_number === '') {
    $message = "Please enter a table number.";
    $message_type = "error";

} elseif (strlen($table_number) > 30) {
    $message = "Table number cannot exceed 30 characters.";
    $message_type = "error";

} elseif ($seating_capacity < 1 || $seating_capacity > 30) {
    $message = "Seating capacity must be between 1 and 30.";
    $message_type = "error";

} else {

    $qr_token = bin2hex(random_bytes(32));

    $stmt = $conn->prepare("
        INSERT INTO restaurant_tables
        (hotel_id, table_number, qr_token, seating_capacity)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "issi",
        $hotel_id,
        $table_number,
        $qr_token,
        $seating_capacity
    );

    
    if ($stmt->execute()) {

        // Get the ID of the newly created table
        $table_id = $conn->insert_id;

        // Build the QR entry URL
        $qr_url = "http://localhost:8012/DineFlow/customer/qr_entry.php?token="
                . urlencode($qr_token);

        // Define Python script and QR image paths
        $python_script = realpath(__DIR__ . "/../python/qr_generator.py");

        $qr_directory = __DIR__ . "/../assets/qr_codes";

        // Create QR folder if it does not exist
        if (!is_dir($qr_directory)) {
            mkdir($qr_directory, 0755, true);
        }

        $qr_path = $qr_directory . "/table_" . $table_id . ".png";

        if ($python_script === false || !is_dir($qr_directory)) {

            $message = "Table added, but QR generation setup failed.";
            $message_type = "error";

        } else {

            // Execute Python QR generator
            $command = "py " .
                escapeshellarg($python_script) . " " .
                escapeshellarg($qr_url) . " " .
                escapeshellarg($qr_path) . " 2>&1";

            $output = [];
            $return_code = 0;

            exec($command, $output, $return_code);

            if ($return_code === 0 && file_exists($qr_path)) {

                header("Location: manage_tables.php?success=1");
                exit;

            } else {

                $message = "Table added, but QR image generation failed.";
                $message_type = "error";

            }
        }

    } else {
        if ($stmt->errno === 1062) {
            $message = "This table number already exists.";
        } else {
            $message = "Unable to add table. Please try again.";
        }

        $message_type = "error";
    }


    $stmt->close();
}
}


// Edit an existing restaurant table
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_table'])) {

    // CSRF protection
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please refresh the page.");
    }

    // Get submitted values
    $table_id = (int)($_POST['table_id'] ?? 0);
    $table_number = trim($_POST['table_number'] ?? '');
    $seating_capacity = (int)($_POST['seating_capacity'] ?? 0);
    $status = $_POST['status'] ?? '';
    $occupancy_status = $_POST['occupancy_status'] ?? '';

    // Validate inputs
    if ($table_id <= 0) {
        $message = "Invalid table selected.";
        $message_type = "error";

    } elseif ($table_number === '' || strlen($table_number) > 30) {
        $message = "Enter a valid table number (maximum 30 characters).";
        $message_type = "error";

    } elseif ($seating_capacity < 1 || $seating_capacity > 30) {
        $message = "Seating capacity must be between 1 and 30.";
        $message_type = "error";

    } elseif (!in_array($status, ['Active', 'Inactive'], true)) {
        $message = "Invalid operational status selected.";
        $message_type = "error";

    } elseif (!in_array($occupancy_status, ['Available', 'Occupied', 'Reserved'], true)) {
        $message = "Invalid occupancy status selected.";
        $message_type = "error";

    } else {

        // Update table details and statuses
        $stmt = $conn->prepare("
            UPDATE restaurant_tables
            SET
                table_number = ?,
                seating_capacity = ?,
                status = ?,
                occupancy_status = ?
            WHERE id = ? AND hotel_id = ?
        ");

        $stmt->bind_param(
            "sissii",
            $table_number,
            $seating_capacity,
            $status,
            $occupancy_status,
            $table_id,
            $hotel_id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: manage_tables.php?edit_success=1");
            exit;
        }

        if ($stmt->errno === 1062) {
            $message = "This table number already exists.";
        } else {
            $message = "Unable to update table. Please try again.";
        }

        $message_type = "error";
        $stmt->close();
    }
}

   // Delete an existing restaurant table
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_table'])) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please refresh the page.");
    }

    $table_id = (int)($_POST['table_id'] ?? 0);

    if ($table_id <= 0) {
        die("Invalid table selected.");
    }

    // Check that the table belongs to this manager
    // and is currently available
    $stmt = $conn->prepare("
        SELECT id
        FROM restaurant_tables
        WHERE id = ?
          AND hotel_id = ?
          AND occupancy_status = 'Available'
        LIMIT 1
    ");

    $stmt->bind_param("ii", $table_id, $hotel_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $table = $result->fetch_assoc();
    $stmt->close();

    if (!$table) {
        die("Table cannot be deleted. It may be occupied, reserved, or unavailable.");
    }

    // Delete the table
    $stmt = $conn->prepare("
        DELETE FROM restaurant_tables
        WHERE id = ? AND hotel_id = ?
    ");

    $stmt->bind_param("ii", $table_id, $hotel_id);

    if ($stmt->execute() && $stmt->affected_rows === 1) {

        // Delete its generated QR image
        $qr_path = __DIR__ . "/../assets/qr_codes/table_" . $table_id . ".png";

        if (file_exists($qr_path)) {
            unlink($qr_path);
        }

        $stmt->close();

        header("Location: manage_tables.php?delete_success=1");
        exit;

    } else {
        $stmt->close();
        die("Unable to delete table.");
    }
}

// Success messages
if (isset($_GET['success'])) {
    $message = "New restaurant table added successfully!";
    $message_type = "success";
}

if (isset($_GET['edit_success'])) {
    $message = "Table details updated successfully!";
    $message_type = "success";
}

if (isset($_GET['delete_success'])) {
    $message = "Restaurant table deleted successfully!";
    $message_type = "success";
}

// Fetch all tables belonging to this manager's restaurant
$stmt = $conn->prepare("
    SELECT
    id,
    table_number,
    seating_capacity,
    status,
    occupancy_status,
    last_activity,
    created_at
    FROM restaurant_tables
    WHERE hotel_id = ?
    ORDER BY id DESC
");

$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$result = $stmt->get_result();
$tables = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

// Calculate table statistics
$total_tables = count($tables);
$active_tables = 0;
$inactive_tables = 0;

foreach ($tables as $table) {
    if ($table['status'] === 'Active') {
        $active_tables++;
    } else {
        $inactive_tables++;
    }
}

// Fetch restaurant name
$hotel_stmt = $conn->prepare("
    SELECT hotel_name FROM hotels WHERE id = ?
");

$hotel_stmt->bind_param("i", $hotel_id);
$hotel_stmt->execute();

$hotel_result = $hotel_stmt->get_result();
$hotel = $hotel_result->fetch_assoc();

$hotel_stmt->close();

$restaurant_name = $hotel['hotel_name'] ?? 'My Restaurant';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Tables | DineFlow</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --background: #0b1120;
    --sidebar: #080e1c;
    --surface: #111c30;
    --surface-hover: #17243a;
    --border: #24334a;
    --cyan: #38bdf8;
    --cyan-dark: #0ea5e9;
    --white: #f8fafc;
    --muted: #94a3b8;
    --green: #4ade80;
    --red: #f87171;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    min-height: 100vh;
    background:
        radial-gradient(ellipse at 80% 0%, rgba(14,165,233,.08), transparent 35%),
        var(--background);
    color: var(--white);
}

/* SIDEBAR */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    padding: 30px 18px;
    background: var(--sidebar);
    border-right: 1px solid var(--border);
    z-index: 100;
}

.brand {
    text-align: center;
    font-size: 25px;
    font-weight: 700;
    color: var(--cyan);
    margin-bottom: 42px;
}

.brand span {
    color: var(--white);
}

.nav-label {
    color: #64748b;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1.5px;
    margin: 25px 12px 13px;
}

.sidebar ul {
    list-style: none;
}

.sidebar li {
    margin-bottom: 8px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    border-radius: 9px;
    text-decoration: none;
    color: #a8b5c8;
    font-size: 13px;
    transition: .25s;
}

.sidebar a:hover {
    background: rgba(56,189,248,.07);
    color: var(--white);
}

.sidebar a.active {
    background: rgba(56,189,248,.11);
    color: var(--cyan);
    border: 1px solid rgba(56,189,248,.18);
    box-shadow: inset 3px 0 var(--cyan);
}

.sidebar .logout {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
}

/* MAIN CONTENT */
.main-content {
    margin-left: 250px;
    padding: 38px 25px;
    min-height: 100vh;
    width: auto;
    box-sizing: border-box;
}

.content {
    max-width: 1200px;
    margin: auto;
}

/* TOP BAR */

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 38px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}

.restaurant-info {
    color: var(--muted);
    font-size: 12px;
}

.restaurant-info strong {
    color: var(--white);
    font-weight: 500;
}

.manager-label {
    color: var(--cyan);
    background: rgba(56,189,248,.09);
    border: 1px solid rgba(56,189,248,.16);
    border-radius: 20px;
    padding: 8px 14px;
    font-size: 11px;
}

/* PAGE HEADER */

.eyebrow {
    color: var(--cyan);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

h1 {
    font-size: 30px;
    font-weight: 600;
    letter-spacing: -.7px;
    margin-bottom: 8px;
}

.subtitle {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 32px;
}

/* STATISTICS */

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card {
    background: linear-gradient(145deg, #14233a, #101a2c);
    border: 1px solid var(--border);
    border-radius: 13px;
    padding: 22px;
    transition: .25s;
}

.stat-card:hover {
    transform: translateY(-3px);
    border-color: rgba(56,189,248,.35);
}

.stat-title {
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 12px;
}

.stat-value {
    font-size: 27px;
    font-weight: 600;
    color: var(--white);
}

.stat-card.active-stat .stat-value {
    color: var(--green);
}

.stat-card.inactive-stat .stat-value {
    color: #fbbf24;
}

.stat-note {
    color: #64748b;
    font-size: 10px;
    margin-top: 5px;
}

/* CONTENT PANELS */

.panel {
    background: linear-gradient(145deg, #121f34, #0e192b);
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 27px;
    margin-bottom: 24px;
    box-shadow: 0 12px 30px rgba(0,0,0,.12);
}

.panel-heading {
    margin-bottom: 22px;
}

.panel-heading h2 {
    font-size: 17px;
    font-weight: 600;
    margin-bottom: 6px;
}

.panel-heading p {
    color: var(--muted);
    font-size: 11px;
}

/* ADD TABLE FORM */

.add-form {
    display: flex;
    align-items: center;
    gap: 13px;
    flex-wrap: wrap;
}

.add-form input[type="number"] {
    max-width: 180px;
}

.add-form input {
    flex: 1;
    min-width: 220px;
    max-width: 440px;
    height: 48px;
    padding: 0 15px;
    background: #0a1425;
    color: var(--white);
    border: 1px solid #293951;
    border-radius: 9px;
    outline: none;
    font-size: 12px;
}

.add-form input::placeholder {
    color: #718096;
}

.add-form input:focus {
    border-color: var(--cyan);
    box-shadow: 0 0 0 3px rgba(56,189,248,.1);
}

.add-btn {
    height: 48px;
    padding: 0 23px;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: #061321;
    border: none;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .25s;
}

.add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(14,165,233,.22);
}

/* MESSAGES */

.message {
    padding: 13px 16px;
    border-radius: 9px;
    font-size: 12px;
    margin-bottom: 20px;
}

.message.success {
    color: var(--green);
    background: rgba(74,222,128,.08);
    border: 1px solid rgba(74,222,128,.2);
}

.message.error {
    color: var(--red);
    background: rgba(248,113,113,.08);
    border: 1px solid rgba(248,113,113,.2);
}

/* TABLE TOOLBAR */

.table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.table-toolbar h2 {
    font-size: 17px;
    font-weight: 600;
}

.table-count {
    color: var(--muted);
    font-size: 11px;
}

.search-box {
    width: 250px;
    max-width: 100%;
    height: 40px;
    padding: 0 13px;
    color: var(--white);
    background: #0a1425;
    border: 1px solid var(--border);
    border-radius: 8px;
    outline: none;
    font-size: 11px;
}

.search-box:focus {
    border-color: var(--cyan);
}

/* TABLE */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 580px;
    border-collapse: collapse;
}

thead {
    background: #0b1628;
}

th {
    padding: 15px;
    color: #8da7c2;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .8px;
    text-align: left;
    text-transform: uppercase;
}

td {
    padding: 17px 15px;
    color: #d4deeb;
    font-size: 12px;
    border-bottom: 1px solid var(--border);
}

tbody tr {
    transition: .2s;
}

tbody tr:hover {
    background: rgba(56,189,248,.035);
}

tbody tr:last-child td {
    border-bottom: none;
}

.table-id {
    color: #718096;
}

.table-name {
    color: var(--white);
    font-weight: 500;
}


/* TABLE STATUS UPDATE FORM */

.status-update-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 150px;
    margin-top: 12px;
}

.status-update-form label {
    color: #94a3b8;
    font-size: 10px;
    font-weight: 500;
}

.status-update-form select {
    width: 100%;
    height: 36px;
    padding: 0 10px;
    color: #f8fafc;
    background: #0a1425;
    border: 1px solid #293951;
    border-radius: 7px;
    outline: none;
    font-size: 11px;
    cursor: pointer;
}

.status-update-form select:focus {
    border-color: #38bdf8;
}

.status-update-form button {
    width: 100%;
    height: 35px;
    margin-top: 4px;
    color: #061321;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    border: none;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.status-update-form button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(56,189,248,.2);
}

/* STATUS BADGES */

.status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 500;
}

.status.active {
    color: var(--green);
    background: rgba(74,222,128,.1);
}

.status.inactive {
    color: #fbbf24;
    background: rgba(251,191,36,.1);
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 48px 15px;
}

.empty-icon {
    font-size: 35px;
    margin-bottom: 13px;
}

.empty-state h3 {
    font-size: 15px;
    margin-bottom: 8px;
}

.empty-state p {
    color: var(--muted);
    font-size: 11px;
}

/* FOOTER */

.page-footer {
    color: #64748b;
    font-size: 10px;
    text-align: center;
    padding: 15px 0;
}

/* RESPONSIVE */

/* Tablet and smaller desktop screens */
@media (max-width: 1000px) {
    .sidebar {
        width: 220px;
    }

    .main-content {
        margin-left: 220px;
        width: calc(100% - 220px);
        padding: 30px 24px;
    }
}

/* Mobile screens */
@media (max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        min-height: 0;
        padding: 18px;
    }

    .brand {
        margin-bottom: 20px;
    }

    .sidebar ul {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .sidebar li {
        margin: 0;
    }

    .sidebar a {
        padding: 9px 10px;
        font-size: 11px;
    }

    .sidebar .logout {
        position: static;
        margin-top: 12px;
    }

    .main-content {
        width: 100%;
        margin-left: 0;
        padding: 23px 16px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .topbar {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    h1 {
        font-size: 24px;
    }

    .panel {
        padding: 19px;
    }

    .add-form {
        flex-direction: column;
        align-items: stretch;
    }

    .add-form input {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .add-btn {
        width: 100%;
    }

    .table-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .search-box {
        width: 100%;
    }
}

/* EDIT TABLE MODAL — available on desktop and mobile */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, .75);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.modal-box {
    width: 100%;
    max-width: 430px;
    max-height: calc(100vh - 40px);
    overflow-y: auto;
    padding: 28px;
    background: #111c30;
    border: 1px solid var(--border);
    border-radius: 15px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .4);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.modal-header h2 {
    font-size: 19px;
}

.close-btn {
    background: none;
    border: none;
    color: var(--muted);
    font-size: 27px;
    cursor: pointer;
}

.modal-description {
    color: var(--muted);
    font-size: 11px;
    margin: 10px 0 22px;
}

.edit-form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.edit-form label {
    color: #cbd5e1;
    font-size: 12px;
    margin-top: 8px;
}


/* EDIT FORM INPUTS AND DROPDOWNS */

.edit-form input,
.edit-form select {
    width: 100%;
    height: 46px;
    padding: 0 14px;
    color: #f8fafc;
    background-color: #0a1425;
    border: 1px solid #2a3b55;
    border-radius: 9px;
    outline: none;
    font-size: 12px;
    font-family: 'Poppins', sans-serif;
    transition: all 0.25s ease;
}

/* Focus effect */

.edit-form input:focus,
.edit-form select:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12);
}

/* Dropdown appearance */

.edit-form select {
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    padding-right: 38px;

    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2338bdf8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");

    background-repeat: no-repeat;
    background-position: right 14px center;
}

/* Dropdown options */

.edit-form select option {
    background: #111c30;
    color: #f8fafc;
    padding: 10px;
}

/* Hover effect */

.edit-form select:hover,
.edit-form input:hover {
    border-color: #38bdf8;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}

.cancel-btn,
.save-btn {
    padding: 10px 17px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.cancel-btn {
    color: var(--white);
    background: #263449;
    border: 1px solid var(--border);
}

.save-btn {
    color: #061321;
    background: var(--cyan);
    border: none;
}

/* EDIT BUTTON */
button.edit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 75px;
    height: 34px;
    padding: 0 16px;
    background: rgba(56, 189, 248, .12);
    color: #38bdf8;
    border: 1px solid rgba(56, 189, 248, .4);
    border-radius: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: none;
}

button.edit-btn:hover {
    background: #38bdf8;
    color: #061321;
}

.view-qr-btn {
    display: inline-block;
    padding: 8px 14px;
    margin: 4px;
    background: #38bdf8;
    color: #0b1120;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.view-qr-btn:hover {
    background: #0ea5e9;
    border-color: #0ea5e9;
    color: #ffffff;
    transform: translateY(-2px);
}

.delete-form {
    margin-top: 12px;
}

.delete-table-btn {
    width: 100%;
    padding: 11px;
    background: rgba(248, 113, 113, 0.12);
    color: #f87171;
    border: 1px solid rgba(248, 113, 113, 0.4);
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

.delete-table-btn:hover {
    background: #ef4444;
    color: white;
}

</style>
</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="brand">Dine<span>Flow</span></div>

    <p class="nav-label">MAIN MENU</p>

    <ul>
        <li>
            <a href="manager_dashboard.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="view_order.php">
                📦 View Orders
            </a>
        </li>

        <li>
            <a href="manager_menu.php">
                🍽 Manage Menu
            </a>
        </li>

        <li>
            <a href="manage_tables.php" class="active">
                🪑 Manage Tables
            </a>
        </li>

        <li>
            <a href="manager_profile.php">
                👤 Profile
            </a>
        </li>
    </ul>

    <div class="logout">
        <a href="../logout.php">
            🔒 Logout
        </a>
    </div>

</aside>


<!-- MAIN CONTENT -->

<main class="main-content">

<div class="content">

    <!-- TOP BAR -->

    <div class="topbar">

        <div class="restaurant-info">
            Restaurant / <strong><?= htmlspecialchars($restaurant_name); ?></strong>
        </div>

        <div class="manager-label">
            ● Manager Workspace
        </div>

    </div>


    <!-- PAGE HEADER -->

    <div class="page-header">

        <p class="eyebrow">RESTAURANT OPERATIONS</p>

        <h1>Table Management</h1>

        <p class="subtitle">
            Organise your restaurant seating and prepare tables
            for seamless QR-based ordering.
        </p>

    </div>


    <!-- TABLE STATISTICS -->

    <section class="stats">

        <div class="stat-card">

            <p class="stat-title">Total Tables</p>

            <h2 class="stat-value">
                <?= $total_tables; ?>
            </h2>

            <p class="stat-note">Registered restaurant tables</p>

        </div>


        <div class="stat-card active-stat">

            <p class="stat-title">Active Tables</p>

            <h2 class="stat-value">
                <?= $active_tables; ?>
            </h2>

            <p class="stat-note">Tables currently enabled</p>

        </div>


        <div class="stat-card inactive-stat">

            <p class="stat-title">Inactive Tables</p>

            <h2 class="stat-value">
                <?= $inactive_tables; ?>
            </h2>

            <p class="stat-note">Tables currently disabled</p>

        </div>

    </section>


    <!-- ADD TABLE -->

    <section class="panel">

        <div class="panel-heading">

            <h2>Add New Table</h2>

            <p>
                Register a new seating table in your restaurant.
            </p>

        </div>

        <?php if (!empty($message)): ?>

            <div class="message <?= htmlspecialchars($message_type); ?>">
                <?= htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <form method="POST" class="add-form">

            <input
                type="text"
                name="table_number"
                placeholder="Enter table number (e.g. Table 01)"
                maxlength="30"
                required
            >

            <input
                type="number"
                name="seating_capacity"
                placeholder="Seating capacity"
                min="1"
                max="30"
                value="4"
                required
            >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <button type="submit" name="add_table" class="add-btn">
                + Add New Table
            </button>

        </form>

    </section>


    <!-- TABLE DIRECTORY -->

    <section class="panel">

        <div class="table-toolbar">

            <div>
                <h2>Your Restaurant Tables</h2>

                <p class="table-count">
                    <?= $total_tables; ?> registered table(s)
                </p>
            </div>

            <input
                type="search"
                id="tableSearch"
                class="search-box"
                placeholder="Search table number..."
                aria-label="Search tables"
            >

        </div>


        <div class="table-wrapper">

            <table id="tablesTable">

                <thead>

                    <tr>
                        <th>Table ID</th>
                        <th>Table Number</th>
                        <th>Capacity</th>
                        <th>Occupancy</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody id="tableBody">

                    <?php if ($total_tables > 0): ?>

                        <?php foreach ($tables as $table): ?>

                            <tr>

                                <td class="table-id">
                                    #<?= (int)$table['id']; ?>
                                </td>

                                <td class="table-name">
                                    <?= htmlspecialchars($table['table_number']); ?>
                                </td>

                                <td>
                                    <?= (int)$table['seating_capacity']; ?> Seats
                                </td>

                                <td>
                                    <?= htmlspecialchars($table['occupancy_status']); ?>
                                </td>

                                <td>

                                    <?php if ($table['status'] === 'Active'): ?>

                                        <span class="status active">
                                            ● Active
                                        </span>

                                    <?php else: ?>

                                        <span class="status inactive">
                                            ● Inactive
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars($table['created_at']); ?>
                                </td>

                                
                            
                                <td>
                                   
                                <button
                                    type="button"
                                    class="edit-btn"
                                    data-table-id="<?= (int)$table['id']; ?>"
                                    data-table-number="<?= htmlspecialchars($table['table_number'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-capacity="<?= (int)$table['seating_capacity']; ?>"
                                    data-status="<?= htmlspecialchars($table['status'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-occupancy="<?= htmlspecialchars($table['occupancy_status'], ENT_QUOTES, 'UTF-8'); ?>"
                                >
                                    Edit
                                </button>
                                <a
                                    href="view_qr.php?table_id=<?= (int)$table['id']; ?>"
                                    class="view-qr-btn"
                                    style="text-decoration:none;"
                                >
                                    View QR
                                </a>

                                </td>



                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">

                                <div class="empty-state">

                                    <div class="empty-icon">🪑</div>

                                    <h3>No Tables Added Yet</h3>

                                    <p>
                                        Start by adding your first restaurant table.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

            <p id="noResults" style="display:none; color:#94a3b8; padding:25px; font-size:12px;">
                No matching tables found.
            </p>

        </div>

    </section>


    <footer class="page-footer">
        DineFlow Restaurant Management System
    </footer>

</div>

</main>


<!-- EDIT TABLE MODAL -->
<div id="editModal" class="modal-overlay">
    <div class="modal-box">

        <div class="modal-header">
            <h2>Edit Table</h2>
            <button type="button" class="close-btn"
                onclick="closeEditModal()">&times;</button>
        </div>

        <p class="modal-description">
            Update table details and operational status.
        </p>

        <form method="POST" class="edit-form">

            <input type="hidden" name="edit_table" value="1">

            <input type="hidden" name="table_id" id="editTableId">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

            <label>Table Number</label>
            <input type="text" name="table_number"
                id="editTableNumber" maxlength="30" required>

            <label>Seating Capacity</label>
            <input type="number" name="seating_capacity"
                id="editCapacity" min="1" max="30" required>

            
            <label>Operational Status</label>
            <select name="status" id="editStatus" required>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>

            <label>Occupancy Status</label>
            <select name="occupancy_status" id="editOccupancy" required>
                <option value="Available">Available</option>
                <option value="Occupied">Occupied</option>
                <option value="Reserved">Reserved</option>
            </select>


            <div class="modal-actions">
                <button type="button" class="cancel-btn"
                    onclick="closeEditModal()">Cancel</button>

                <button type="submit" class="save-btn">
                    Save Changes
                </button>
            </div>

        </form>
        <form method="POST" class="delete-form"
      onsubmit="return confirm('Are you sure you want to delete this table?');">

    <input type="hidden" name="delete_table" value="1">

    <input type="hidden" name="table_id" id="deleteTableId">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

    <button type="submit" class="delete-table-btn">
        Delete Table
    </button>

</form>
    </div>
</div>

<!-- LIVE TABLE SEARCH -->

<script>


document.addEventListener('click', function(event) {
    const button = event.target.closest('.edit-btn');

    if (button) {
        document.getElementById('editTableId').value =
            button.dataset.tableId;

        document.getElementById('editTableNumber').value =
            button.dataset.tableNumber;

        document.getElementById('editCapacity').value =
            button.dataset.capacity;

        document.getElementById('editStatus').value =
        button.dataset.status;

        document.getElementById('editOccupancy').value =
        button.dataset.occupancy;

        document.getElementById('deleteTableId').value =
        button.dataset.tableId;

        document.getElementById('editModal').style.display = 'flex';
    }

    if (event.target.id === 'editModal') {
        closeEditModal();
    }
});

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}


const searchInput = document.getElementById('tableSearch');
const tableBody = document.getElementById('tableBody');
const noResults = document.getElementById('noResults');

searchInput.addEventListener('input', function () {

    const searchValue = this.value.toLowerCase().trim();

    const rows = tableBody.querySelectorAll('tr');

    let visibleRows = 0;

    rows.forEach(function (row) {

        const text = row.textContent.toLowerCase();

        const matches = text.includes(searchValue);

        row.style.display = matches ? '' : 'none';

        if (matches) {
            visibleRows++;
        }

    });

    noResults.style.display =
        visibleRows === 0 && rows.length > 0 ? 'block' : 'none';

});

</script>

</body>
</html>
