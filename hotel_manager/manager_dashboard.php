
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();
require_once '../db.php';

/* ================= AUTHENTICATION ================= */

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'manager' ||
    !isset($_SESSION['hotel_id'])
) {
    header("Location: ../manager_login.php");
    exit;
}

$hotel_id = (int) $_SESSION['hotel_id'];

/* ================= HELPER ================= */

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/* ================= HOTEL INFORMATION ================= */

$stmt = $conn->prepare(
    "SELECT hotel_name, location, image, status
     FROM hotels
     WHERE id = ?
     LIMIT 1"
);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$hotel = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$hotel) {
    exit("Hotel details could not be found.");
}

/* ================= ORDER STATISTICS ================= */

$stmt = $conn->prepare(
    "SELECT
        COUNT(*) AS total_orders,
        SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) AS pending_orders,
        COALESCE(SUM(total_amount), 0) AS total_earnings
     FROM orders
     WHERE hotel_id = ?"
);

$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

$total_orders = (int)($stats['total_orders'] ?? 0);
$pending_orders = (int)($stats['pending_orders'] ?? 0);
$total_earnings = (float)($stats['total_earnings'] ?? 0);

/* ================= TOP 5 ORDERED ITEMS ================= */

$stmt = $conn->prepare(
    "SELECT
        m.item_name,
        SUM(oi.quantity) AS total_quantity
     FROM order_items oi
     INNER JOIN orders o
        ON oi.order_id = o.id
     INNER JOIN menu m
        ON oi.menu_id = m.id
        AND m.hotel_id = o.hotel_id
     WHERE o.hotel_id = ?
     GROUP BY m.id, m.item_name
     ORDER BY total_quantity DESC
     LIMIT 5"
);

$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$chartDataQuery = $stmt->get_result();

$foodNames = [];
$foodQtys = [];

while ($row = $chartDataQuery->fetch_assoc()) {
    $foodNames[] = $row['item_name'];
    $foodQtys[] = (int)$row['total_quantity'];
}

$stmt->close();

/* ================= CHART DATA ================= */

$foodNamesJson = json_encode(
    $foodNames,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
);

$foodQtysJson = json_encode($foodQtys);

if ($foodNamesJson === false) {
    $foodNamesJson = '[]';
}

if ($foodQtysJson === false) {
    $foodQtysJson = '[]';
}

$hotel_status = ucfirst(strtolower($hotel['status'] ?? 'Unknown'));
$is_active = strtolower($hotel['status'] ?? '') === 'active';

$username = $_SESSION['username'] ?? 'Manager';
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manager Dashboard | <?= e($hotel['hotel_name']) ?> | DineFlow</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* ================= GLOBAL ================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

:root {
    --background: #0f172a;
    --sidebar: #020617;
    --surface: #111c30;
    --surface-light: #17243a;
    --border: #263449;

    --primary: #38bdf8;
    --primary-hover: #0ea5e9;

    --text: #e5e7eb;
    --muted: #94a3b8;

    --success: #22c55e;
    --warning: #f59e0b;
}

body {
    background: var(--background);
    color: var(--text);
    min-height: 100vh;
    display: flex;
}

/* ================= SIDEBAR ================= */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;

    width: 260px;
    min-width: 260px;
    max-width: 260px;

    height: 100vh;
    min-height: 100vh;

    padding: 25px 15px;
    box-sizing: border-box;

    display: flex;
    flex-direction: column;

    background: var(--sidebar);
    border-right: 1px solid var(--border);

    overflow-y: auto;
    overflow-x: hidden;

    z-index: 1000;
}

.sidebar-brand {
    padding: 8px 5px 25px;
    margin-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

.brand-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 13px;
}

.brand-icon {
    width: 39px;
    height: 39px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(56, 189, 248, 0.12);
    color: var(--primary);

    border: 1px solid rgba(56, 189, 248, 0.2);
    border-radius: 11px;

    font-size: 21px;
    font-weight: 700;
}

.brand-logo span:last-child {
    font-size: 21px;
    font-weight: 700;
    color: var(--text);
    letter-spacing: 0.5px;
}

.sidebar-brand h2 {
    width: 100%;
    text-align: center;

    color: var(--primary);
    font-size: 14px;
    font-weight: 500;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.nav-heading {
    color: #64748b;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1.5px;

    padding: 10px 12px 13px;
}

.sidebar ul {
    list-style: none;
    width: 100%;
}

.sidebar ul li {
    width: 100%;
    margin-bottom: 7px;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;

    width: 100%;
    min-height: 46px;

    padding: 11px 12px;
    box-sizing: border-box;

    border-radius: 9px;

    color: #cbd5e1;
    text-decoration: none;

    font-size: 12px;
    font-weight: 500;

    white-space: nowrap;

    transition: 0.25s ease;
}

.sidebar ul li a:hover {
    background: var(--surface-light);
    color: var(--primary);
}

.sidebar ul li a.active {
    background: rgba(56, 189, 248, 0.12);
    color: var(--primary);
    border: 1px solid rgba(56, 189, 248, 0.15);
}

.nav-icon {
    width: 23px;
    min-width: 23px;
    text-align: center;
    font-size: 17px;
}

.sidebar-footer {
    margin-top: auto;
    padding-top: 18px;
    border-top: 1px solid var(--border);
}

.sidebar-footer p {
    color: #64748b;
    font-size: 10px;
    text-align: center;
}

.main-content {
    margin-left: 260px;

    width: calc(100% - 260px);
    min-height: 100vh;

    padding: 35px 38px;

    box-sizing: border-box;
    min-width: 0;
}

.dashboard-container {
    max-width: 1500px;
    margin: 0 auto;
    width: 100%;
}

/* ================= HEADER ================= */

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    flex-wrap: wrap;
    gap: 20px;

    margin-bottom: 32px;
}

.header-title h1 {
    color: var(--text);
    font-size: 25px;
    font-weight: 600;
    letter-spacing: -0.5px;
}

.header-title h1 span {
    color: var(--primary);
}

.header-title p {
    color: var(--muted);
    font-size: 12px;
    margin-top: 7px;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 13px;
}

.hotel-badge {
    display: flex;
    align-items: center;
    gap: 9px;

    padding: 10px 15px;

    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
}

.hotel-badge-icon {
    font-size: 18px;
}

.hotel-badge-text small {
    display: block;
    color: var(--muted);
    font-size: 9px;
}

.hotel-badge-text strong {
    display: block;
    color: var(--text);
    font-size: 11px;
    font-weight: 500;
    max-width: 180px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* ================= SECTION TITLE ================= */

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;

    margin-bottom: 17px;
}

.section-heading h2 {
    color: var(--text);
    font-size: 16px;
    font-weight: 600;
}

.section-heading p {
    color: var(--muted);
    font-size: 11px;
    margin-top: 4px;
}

/* ================= SUMMARY CARDS ================= */

.cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 17px;
    margin-bottom: 30px;
}

.card {
    position: relative;

    background: var(--surface);
    padding: 21px;

    border: 1px solid var(--border);
    border-radius: 13px;

    min-width: 0;

    transition: transform 0.25s ease, border-color 0.25s ease;
}

.card:hover {
    transform: translateY(-3px);
    border-color: rgba(56, 189, 248, 0.5);
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;

    margin-bottom: 19px;
}

.card-icon {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 11px;
    font-size: 19px;
}

.icon-blue {
    background: rgba(56, 189, 248, 0.12);
    color: #38bdf8;
}

.icon-orange {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.icon-green {
    background: rgba(34, 197, 94, 0.12);
    color: #22c55e;
}

.icon-purple {
    background: rgba(168, 85, 247, 0.12);
    color: #a855f7;
}

.card-label {
    color: var(--muted);
    font-size: 11px;
    font-weight: 500;
}

.card h3 {
    color: var(--text);
    font-size: 25px;
    font-weight: 600;

    margin-bottom: 5px;
    overflow-wrap: anywhere;
}

.card-description {
    color: #64748b;
    font-size: 10px;
}

/* ================= HOTEL STATUS ================= */

.hotel-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 6px 10px;

    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
}

.hotel-status.active {
    background: rgba(34, 197, 94, 0.12);
    color: #4ade80;
}

.hotel-status.inactive {
    background: rgba(239, 68, 68, 0.12);
    color: #f87171;
}

.status-dot {
    width: 7px;
    height: 7px;
    background: currentColor;
    border-radius: 50%;
}

/* ================= CHART SECTION ================= */

.chart-card {
    background: var(--surface);

    padding: 24px;

    border: 1px solid var(--border);
    border-radius: 14px;

    min-width: 0;
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 15px;
    margin-bottom: 25px;
}

.chart-header h2 {
    color: var(--text);
    font-size: 16px;
    font-weight: 600;
}

.chart-header p {
    color: var(--muted);
    font-size: 11px;
    margin-top: 5px;
}

.chart-tag {
    padding: 7px 11px;
    border-radius: 7px;

    background: rgba(56, 189, 248, 0.1);
    color: var(--primary);

    font-size: 10px;
    font-weight: 500;
}

.chart-wrapper {
    position: relative;
    width: 100%;
    height: 320px;
}

.chart-empty {
    text-align: center;
    padding: 55px 15px;
    color: var(--muted);
    font-size: 13px;
}

/* ================= QUICK ACTIONS ================= */

.quick-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-top: 25px;
}

.action-card {
    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 15px;

    padding: 17px 20px;

    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;

    text-decoration: none;
    transition: 0.25s ease;
}

.action-card:hover {
    border-color: var(--primary);
    background: var(--surface-light);
    transform: translateY(-2px);
}

.action-card strong {
    display: block;
    color: var(--text);
    font-size: 12px;
    font-weight: 500;
}

.action-card span {
    display: block;
    color: var(--muted);
    font-size: 10px;
    margin-top: 5px;
}

.action-arrow {
    color: var(--primary);
    font-size: 20px;
}

/* ================= FOOTER ================= */

.dashboard-footer {
    margin-top: 35px;
    padding: 18px 0;

    border-top: 1px solid var(--border);

    color: #64748b;
    font-size: 10px;
    text-align: center;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 1100px) {
    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .main-content {
        padding: 30px 25px;
    }
}

@media (max-width: 768px) {
    body {
        display: block;
    }

    .sidebar {
        position: relative;
        top: auto;
        left: auto;

        width: 100%;
        min-width: 100%;
        max-width: 100%;

        height: auto;
        min-height: auto;

        padding: 18px 15px;
    }

    .sidebar-brand {
        padding-bottom: 17px;
        margin-bottom: 10px;
    }

    .sidebar-brand h2 {
        margin-bottom: 0;
    }

    .sidebar ul {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
    }

    .sidebar ul li {
        margin-bottom: 0;
    }

    .sidebar ul li a {
        font-size: 11px;
        padding: 10px 8px;
        gap: 8px;
    }

    .nav-icon {
        width: 20px;
        min-width: 20px;
        font-size: 15px;
    }

    .nav-heading,
    .sidebar-footer {
        display: none;
    }

    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 25px 18px;
    }

    .dashboard-header {
        align-items: flex-start;
    }

    .header-title h1 {
        font-size: 22px;
    }

    .chart-wrapper {
        height: 280px;
    }
}

@media (max-width: 520px) {
    .main-content {
        padding: 22px 14px;
    }

    .cards {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .card {
        padding: 18px;
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .header-right {
        width: 100%;
    }

    .hotel-badge {
        width: 100%;
    }

    .chart-card {
        padding: 17px;
    }

    .chart-wrapper {
        height: 250px;
    }
}

</style>

<body>

<!-- =============== SIDEBAR =============== -->

<aside class="sidebar">

    <div class="sidebar-brand">

        <div class="brand-logo">
            <span class="brand-icon">D</span>
            <span>DineFlow</span>
        </div>

        <h2><?= e($hotel['hotel_name']); ?></h2>

    </div>

    <ul>

        <li>
            <a class="active" href="manager_dashboard.php">
                <span class="nav-icon">🏠</span>
                Dashboard
            </a>
        </li>

        <li>
            <a href="view_order.php">
                <span class="nav-icon">📦</span>
                View Orders
            </a>
        </li>

        <li>
            <a href="manager_menu.php">
                <span class="nav-icon">🍽️</span>
                Manage Menu
            </a>
        </li>

        <li>
            <a href="manage_tables.php">
                <span class="nav-icon">🪑</span>
                Manage Tables
            </a>
        </li>

        <li>
            <a href="manage_kitchen.php">
                <span class="nav-icon">👨‍🍳</span>
                Manage Kitchen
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
                Profile
            </a>
        </li>

        <li>
            <a href="../logout.php">
                <span class="nav-icon">🔒</span>
                Logout
            </a>
        </li>

    </ul>

    <div class="sidebar-footer">
        <p>DineFlow Restaurant Management</p>
    </div>

</aside>


<!-- =============== MAIN DASHBOARD =============== -->

<main class="main-content">

<div class="dashboard-container">

    <!-- Header -->

    <header class="dashboard-header">

        <div class="header-title">

            <h1>
                Welcome back, <span><?= e($username); ?></span>
            </h1>

            <p>
                Here's an overview of your restaurant's performance.
            </p>

        </div>

        <div class="header-right">

            <div class="hotel-badge">

                <span class="hotel-badge-icon">🏨</span>

                <div class="hotel-badge-text">
                    <small>MANAGING RESTAURANT</small>
                    <strong><?= e($hotel['hotel_name']); ?></strong>
                </div>

            </div>

        </div>

    </header>


    <!-- Summary Section -->

    <div class="section-heading">

        <div>
            <h2>Business Overview</h2>
            <p>Key statistics for your restaurant.</p>
        </div>

    </div>


    <section class="cards">

        <!-- Total Orders -->

        <div class="card">

            <div class="card-top">
                <span class="card-label">TOTAL ORDERS</span>

                <div class="card-icon icon-blue">
                    📦
                </div>
            </div>

            <h3><?= number_format($total_orders); ?></h3>

            <p class="card-description">
                All orders placed
            </p>

        </div>


        <!-- Pending Orders -->

        <div class="card">

            <div class="card-top">
                <span class="card-label">PENDING ORDERS</span>

                <div class="card-icon icon-orange">
                    ⏳
                </div>
            </div>

            <h3><?= number_format($pending_orders); ?></h3>

            <p class="card-description">
                Orders awaiting processing
            </p>

        </div>


        <!-- Earnings -->

        <div class="card">

            <div class="card-top">
                <span class="card-label">TOTAL EARNINGS</span>

                <div class="card-icon icon-green">
                    ₹
                </div>
            </div>

            <h3>₹<?= number_format($total_earnings, 2); ?></h3>

            <p class="card-description">
                Total recorded order value
            </p>

        </div>


        <!-- Hotel Status -->

        <div class="card">

            <div class="card-top">
                <span class="card-label">HOTEL STATUS</span>

                <div class="card-icon icon-purple">
                    🏨
                </div>
            </div>

            <h3>
                <span class="hotel-status <?= $is_active ? 'active' : 'inactive'; ?>">
                    <span class="status-dot"></span>
                    <?= e($hotel_status); ?>
                </span>
            </h3>

            <p class="card-description">
                Current restaurant status
            </p>

        </div>

    </section>


    <!-- Chart Section -->

    <div class="section-heading">

        <div>
            <h2>Popular Menu Items</h2>
            <p>Your five most ordered dishes by quantity.</p>
        </div>

    </div>


    <section class="chart-card">

        <div class="chart-header">

            <div>
                <h2>Top Ordered Items</h2>
                <p>Quantity ordered for each menu item.</p>
            </div>

            <span class="chart-tag">
                TOP 5 ITEMS
            </span>

        </div>

        <?php if (!empty($foodNames)): ?>

            <div class="chart-wrapper">
                <canvas id="topItemsChart"></canvas>
            </div>

        <?php else: ?>

            <div class="chart-empty">
                <p>No order data available yet.</p>
                <p>Popular menu items will appear here after customers place orders.</p>
            </div>

        <?php endif; ?>

    </section>


    <!-- Quick Actions -->

    <div class="section-heading" style="margin-top: 30px;">

        <div>
            <h2>Quick Actions</h2>
            <p>Access your frequently used features.</p>
        </div>

    </div>


    <section class="quick-actions">

        <a href="view_order.php" class="action-card">

            <div>
                <strong>View Orders</strong>
                <span>Review and monitor restaurant orders.</span>
            </div>

            <span class="action-arrow">→</span>

        </a>


        <a href="manager_menu.php" class="action-card">

            <div>
                <strong>Manage Menu</strong>
                <span>View and update your restaurant menu.</span>
            </div>

            <span class="action-arrow">→</span>

        </a>

    </section>


    <!-- Footer -->

    <footer class="dashboard-footer">
        DineFlow · Restaurant Management System
    </footer>

</div>

</main>


<!-- =============== CHART.JS =============== -->

<?php if (!empty($foodNames)): ?>

<script>

const foodNames = <?= $foodNamesJson; ?>;
const foodQuantities = <?= $foodQtysJson; ?>;

const chartCanvas = document.getElementById('topItemsChart');

if (chartCanvas) {

    new Chart(chartCanvas, {

        type: 'bar',

        data: {

            labels: foodNames,

            datasets: [{

                label: 'Quantity Ordered',

                data: foodQuantities,

                backgroundColor: 'rgba(56, 189, 248, 0.75)',

                borderColor: '#38bdf8',

                borderWidth: 1,

                borderRadius: 7,

                maxBarThickness: 55

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            indexAxis: 'y',

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#020617',
                    titleColor: '#38bdf8',
                    bodyColor: '#e5e7eb',
                    borderColor: '#263449',
                    borderWidth: 1,
                    padding: 12
                }

            },

            scales: {

                x: {

                    beginAtZero: true,

                    ticks: {
                        color: '#94a3b8',
                        precision: 0,
                        stepSize: 1
                    },

                    grid: {
                        color: 'rgba(148, 163, 184, 0.10)'
                    }

                },

                y: {

                    ticks: {
                        color: '#cbd5e1',
                        font: {
                            size: 11
                        }
                    },

                    grid: {
                        display: false
                    }

                }

            }

        }

    });

}

</script>

<?php endif; ?>

</body>
</html>
