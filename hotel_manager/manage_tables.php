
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
        header("Location: manage_tables.php?success=1");
        exit;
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

if (isset($_GET['success'])) {
    $message = "New restaurant table added successfully!";
}

// Fetch all tables belonging to this manager's restaurant
$stmt = $conn->prepare("
    SELECT id, table_number, seating_capacity, status, occupancy_status, created_at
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

    width: 260px;
    min-width: 260px;
    max-width: 260px;

    height: 100vh;
    min-height: 100vh;
    box-sizing: border-box;

    background: #020617;
    border-right: 1px solid #1e293b;

    padding: 25px 15px;

    display: flex;
    flex-direction: column;

    overflow-y: auto;
    overflow-x: hidden;

    z-index: 1000;
}

.sidebar h2 {
    color: #38bdf8;
    font-size: 20px;
    margin: 0 0 25px;
    white-space: nowrap;
}

.brand {
    text-align: center;
    font-size: 23px;
    font-weight: 700;
    color: #38bdf8;
    margin-bottom: 45px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.nav-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1.2px;
    margin: 20px 12px 15px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
    width: 100%;
}

.sidebar ul li {
    width: 100%;
    margin-bottom: 8px;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;

    width: 100%;
    min-height: 44px;
    box-sizing: border-box;

    padding: 12px;
    border-radius: 8px;

    color: #cbd5e1;
    text-decoration: none;
    font-size: 13px;

    white-space: nowrap;
    overflow: hidden;
}

.nav-icon {
    width: 22px;
    min-width: 22px;
    text-align: center;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #1e293b;
    color: #38bdf8;
}

.sidebar .logout {
    position: absolute;
    bottom: 25px;
    left: 15px;
    right: 15px;
}

/* MAIN CONTENT */

.main-content {
    margin-left: 260px;
    width: calc(100% - 260px);
    min-height: 100vh;

    box-sizing: border-box;
    padding: 40px 25px;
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

@media(max-width: 1000px) {
    .main-content {
        padding: 30px 24px;
    }

    .sidebar {
        width: 220px;
    }

    .main-content {
        margin-left: 220px;
    }
}

@media(max-width: 768px) {

    .sidebar {
        position: relative;
        width: 100%;
        min-width: 100%;
        max-width: 100%;
        height: auto;
        min-height: auto;
    }

    .brand {
        margin-bottom: 20px;
    }

    .sidebar ul {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
    }

    .sidebar li {
        margin-bottom: 0;
    }

    .sidebar .logout {
        position: static;
        margin-top: 15px;
    }

    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 20px;
    }

    .stats {
        grid-template-columns: 1fr;
    }
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <?= htmlspecialchars($restaurant_name); ?>
    </div>

    <ul>
        <li>
            <a href="manager_dashboard.php">
                <span class="nav-icon">🏠</span>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="view_order.php">
                <span class="nav-icon">📦</span>
                <span>View Orders</span>
            </a>
        </li>

        <li>
            <a href="manager_menu.php">
                <span class="nav-icon">🍽️</span>
                <span>Manage Menu</span>
            </a>
        </li>

        <li>
            <a href="manage_tables.php" class="active">
                <span class="nav-icon">🪑</span>
                <span>Manage Tables</span>
            </a>
        </li>

        <li>
            <a href="manage_kitchen.php">
                <span class="nav-icon">👨‍🍳</span>
                <span>Manage Kitchen</span>
            </a>
        </li>

        <li>
            <a href="manager_inventory.php">
                <span class="nav-icon">📋</span>
                Ingredients
            </a>
        </li>

        <li>
            <a href="manager_inventory_analytics.php">
                <span class="nav-icon">📊</span>
                Inventory Analytics
            </a>
        </li>

        <li>
            <a href="manager_profile.php">
                <span class="nav-icon">👤</span>
                <span>Profile</span>
            </a>
        </li>
        <li>
            <a href="../logout.php">
                <span class="nav-icon">🔒</span>
                <span>Logout</span>
            </a>
    </ul>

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

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">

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


<!-- LIVE TABLE SEARCH -->

<script>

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
