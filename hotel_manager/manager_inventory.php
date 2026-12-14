
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();
require_once '../db.php';

/* Manager Authentication */
if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'manager' ||
    !isset($_SESSION['hotel_id'])
) {
    header("Location: ../login.php");
    exit;
}

$hotel_id = (int) $_SESSION['hotel_id'];

/* Escape Output */
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* Fetch Hotel */
$stmt = $conn->prepare(
    "SELECT hotel_name FROM hotels WHERE id = ?"
);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$hotel = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$hotel) {
    die("Hotel not found.");
}

$hotel_name = $hotel['hotel_name'];

/* Fetch Only This Hotel's Ingredients */
$stmt = $conn->prepare("
    SELECT id, ingredient_name, category,
           quantity, unit, minimum_stock
    FROM ingredient_inventory
    WHERE hotel_id = ?
    ORDER BY ingredient_name ASC
");
$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$result = $stmt->get_result();

$ingredients = [];
$total_ingredients = 0;
$available_stock = 0;
$low_stock = 0;
$out_of_stock = 0;

while ($row = $result->fetch_assoc()) {

    $quantity = (float)$row['quantity'];
    $minimum = (float)$row['minimum_stock'];

    if ($quantity <= 0) {
        $row['stock_status'] = 'Out of Stock';
        $out_of_stock++;
    } elseif ($quantity <= $minimum) {
        $row['stock_status'] = 'Low Stock';
        $low_stock++;
    } else {
        $row['stock_status'] = 'Available';
        $available_stock++;
    }

    $ingredients[] = $row;
    $total_ingredients++;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manager Inventory | <?= e($hotel_name) ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #0f172a;
    color: #e5e7eb;
}

.sidebar {
    width: 220px;
    background: #020617;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    border-right: 1px solid #1e293b;
}

.sidebar h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 40px;
    overflow-wrap: anywhere;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin-bottom: 12px;
}

.sidebar ul li a {
    display: block;
    color: #cbd5e1;
    text-decoration: none;
    padding: 11px 12px;
    border-radius: 8px;
    font-size: 13px;
    transition: 0.2s;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #1e293b;
    color: #38bdf8;
}

.main-content {
    margin-left: 220px;
    padding: 35px 30px;
    min-height: 100vh;
}

header h1 {
    color: #38bdf8;
    font-size: 26px;
}

header p {
    color: #94a3b8;
    font-size: 13px;
    margin-top: 5px;
}

.hotel-info {
    color: #94a3b8;
    font-size: 12px;
    margin-top: 10px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-top: 30px;
}

.stat-card {
    background: #020617;
    padding: 20px;
    border-radius: 12px;
    border: 1px solid #1e293b;
}

.stat-card h3 {
    font-size: 12px;
    color: #94a3b8;
    margin-bottom: 12px;
}

.stat-card p {
    font-size: 27px;
    font-weight: 600;
}

.total { border-left: 4px solid #38bdf8; }
.available { border-left: 4px solid #22c55e; }
.low { border-left: 4px solid #f59e0b; }
.out { border-left: 4px solid #ef4444; }

.inventory-panel {
    background: #020617;
    border: 1px solid #1e293b;
    border-radius: 12px;
    padding: 22px;
    margin-top: 28px;
}

.inventory-panel h2 {
    font-size: 17px;
    margin-bottom: 20px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 700px;
    border-collapse: collapse;
}

th {
    text-align: left;
    color: #94a3b8;
    font-size: 11px;
    padding: 13px;
    border-bottom: 1px solid #334155;
}

td {
    padding: 14px 13px;
    font-size: 12px;
    border-bottom: 1px solid #1e293b;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
}

.status.available {
    background: #052e16;
    color: #86efac;
}

.status.low {
    background: #422006;
    color: #fbbf24;
}

.status.out {
    background: #450a0a;
    color: #fca5a5;
}

.empty-state {
    text-align: center;
    padding: 35px;
    color: #94a3b8;
    font-size: 13px;
}

.readonly-note {
    color: #94a3b8;
    font-size: 11px;
    margin-top: 15px;
}

@media (max-width: 1000px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main-content {
        margin-left: 0;
        padding: 22px;
    }
}

@media (max-width: 500px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <h2><?= e($hotel_name) ?></h2>

    <ul>
        <li><a href="manager_dashboard.php">🏠 Dashboard</a></li>
        <li><a href="view_order.php">📦 View Orders</a></li>
        <li><a href="manager_menu.php">🍽 Manage Menu</a></li>
        <li><a href="manage_tables.php">🪑 Manage Tables</a></li>
        <li><a href="manage_kitchen.php">👨‍🍳 Manage Kitchen</a></li>
        <li><a href="manager_inventory.php" class="active">📋 Ingredients</a></li>
        <li><a href="manager_inventory_analytics.php">📊 Inventory Analytics</a></li>
        <li><a href="manager_profile.php">👤 Profile</a></li>
        <li><a href="../logout.php">🔒 Logout</a></li>
    </ul>
</div>

<div class="main-content">

    <header>
        <h1>Ingredient Inventory</h1>
        <p>View your hotel's kitchen ingredient availability.</p>
        <div class="hotel-info">
            Hotel: <?= e($hotel_name) ?>
        </div>
    </header>

    <section class="stats-grid">

        <div class="stat-card total">
            <h3>Total Ingredients</h3>
            <p><?= $total_ingredients ?></p>
        </div>

        <div class="stat-card available">
            <h3>Available Stock</h3>
            <p><?= $available_stock ?></p>
        </div>

        <div class="stat-card low">
            <h3>Low Stock</h3>
            <p><?= $low_stock ?></p>
        </div>

        <div class="stat-card out">
            <h3>Out of Stock</h3>
            <p><?= $out_of_stock ?></p>
        </div>

    </section>

    <section class="inventory-panel">

        <h2>Ingredient Details</h2>

        <?php if (empty($ingredients)): ?>

            <div class="empty-state">
                No ingredients have been added to the inventory yet.
            </div>

        <?php else: ?>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Ingredient</th>
                            <th>Category</th>
                            <th>Available Quantity</th>
                            <th>Minimum Stock</th>
                            <th>Stock Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($ingredients as $item): ?>
                            <tr>
                                <td><?= e($item['ingredient_name']) ?></td>
                                <td><?= e($item['category']) ?></td>

                                <td>
                                    <?= e($item['quantity']) ?>
                                    <?= e($item['unit']) ?>
                                </td>

                                <td>
                                    <?= e($item['minimum_stock']) ?>
                                    <?= e($item['unit']) ?>
                                </td>

                                <td>
                                    <?php if ($item['stock_status'] === 'Available'): ?>
                                        <span class="status available">Available</span>
                                    <?php elseif ($item['stock_status'] === 'Low Stock'): ?>
                                        <span class="status low">Low Stock</span>
                                    <?php else: ?>
                                        <span class="status out">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php endif; ?>

        <p class="readonly-note">
            <span>Read-only access:</span>
            Inventory quantities and ingredient details are managed by the kitchen team.
        </p>

    </section>

</div>

</body>
</html>
