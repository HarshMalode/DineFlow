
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
    header("Location: ../manager_login.php");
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

/* Fetch Inventory for Assigned Hotel */
$stmt = $conn->prepare("
    SELECT ingredient_name, category,
           quantity, unit, minimum_stock
    FROM ingredient_inventory
    WHERE hotel_id = ?
    ORDER BY ingredient_name ASC
");
$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$result = $stmt->get_result();
$ingredients = [];

while ($row = $result->fetch_assoc()) {
    $ingredients[] = $row;
}

$stmt->close();

/* Initialize Analytics */
$total_ingredients = count($ingredients);
$available_stock = 0;
$low_stock = 0;
$out_of_stock = 0;

$category_data = [];

$status_data = [
    'Available' => 0,
    'Low Stock' => 0,
    'Out of Stock' => 0
];

$attention_ingredients = [];

/* Calculate Inventory Analytics */
foreach ($ingredients as $ingredient) {

    $quantity = (float)$ingredient['quantity'];
    $minimum = (float)$ingredient['minimum_stock'];

    if ($quantity <= 0) {
        $status = 'Out of Stock';
        $out_of_stock++;
    } elseif ($quantity <= $minimum) {
        $status = 'Low Stock';
        $low_stock++;
    } else {
        $status = 'Available';
        $available_stock++;
    }

    $status_data[$status]++;

    $category = $ingredient['category'];

    if (!isset($category_data[$category])) {
        $category_data[$category] = 0;
    }

    $category_data[$category]++;

    if ($status !== 'Available') {
        $attention_ingredients[] = [
            'name' => $ingredient['ingredient_name'],
            'quantity' => $quantity,
            'minimum' => $minimum,
            'unit' => $ingredient['unit'],
            'status' => $status,
            'shortage' => max(0, $minimum - $quantity)
        ];
    }
}

/* Sort: Out of Stock First */
usort($attention_ingredients, function ($a, $b) {
    if ($a['status'] === $b['status']) {
        return strcmp($a['name'], $b['name']);
    }

    return ($a['status'] === 'Out of Stock') ? -1 : 1;
});

/* Chart Data */
$category_labels = array_keys($category_data);
$category_values = array_values($category_data);

$status_labels = array_keys($status_data);
$status_values = array_values($status_data);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory Analytics | <?= e($hotel_name) ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

.charts-grid {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 20px;
    margin-top: 25px;
}

.panel {
    background: #020617;
    border: 1px solid #1e293b;
    border-radius: 12px;
    padding: 22px;
    min-width: 0;
}

.panel h2 {
    font-size: 16px;
    margin-bottom: 20px;
}

.chart-container {
    height: 280px;
    position: relative;
}

.table-panel {
    margin-top: 25px;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 650px;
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
    color: #94a3b8;
    padding: 30px;
    font-size: 13px;
}

.readonly-note {
    color: #94a3b8;
    font-size: 11px;
    margin-top: 15px;
}

@media(max-width: 1000px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .charts-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 768px) {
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

@media(max-width: 500px) {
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
        <li><a href="manager_inventory.php">📋 Ingredients</a></li>
        <li><a href="manager_inventory_analytics.php" class="active">📊 Inventory Analytics</a></li>
        <li><a href="manager_profile.php">👤 Profile</a></li>
        <li><a href="../logout.php">🔒 Logout</a></li>
    </ul>
</div>

<div class="main-content">

    <header>
        <h1>Inventory Analytics</h1>
        <p>Monitor ingredient availability and identify stock shortages.</p>
        <div class="hotel-info">
            Hotel: <?= e($hotel_name) ?>
        </div>
    </header>

    <!-- SUMMARY CARDS -->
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

    <!-- CHARTS -->
    <section class="charts-grid">

        <div class="panel">
            <h2>Stock Health Overview</h2>
            <div class="chart-container">
                <canvas id="stockChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <h2>Category-wise Ingredients</h2>
            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

    </section>

    <!-- ATTENTION TABLE -->
    <section class="panel table-panel">

        <h2>Ingredients Requiring Attention</h2>

        <?php if (empty($attention_ingredients)): ?>

            <div class="empty-state">
                All ingredients are currently above their minimum stock levels.
            </div>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>Ingredient</th>
                        <th>Current Stock</th>
                        <th>Minimum Stock</th>
                        <th>Shortage</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($attention_ingredients as $item): ?>
                        <tr>
                            <td><?= e($item['name']) ?></td>

                            <td>
                                <?= e($item['quantity']) ?>
                                <?= e($item['unit']) ?>
                            </td>

                            <td>
                                <?= e($item['minimum']) ?>
                                <?= e($item['unit']) ?>
                            </td>

                            <td>
                                <?= e($item['shortage']) ?>
                                <?= e($item['unit']) ?>
                            </td>

                            <td>
                                <?php if ($item['status'] === 'Out of Stock'): ?>
                                    <span class="status out">Out of Stock</span>
                                <?php else: ?>
                                    <span class="status low">Low Stock</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

        <p class="readonly-note">
            Read-only access: Inventory is managed by the kitchen team.
        </p>

    </section>

</div>

<script>
const statusLabels = <?= json_encode(
    $status_labels,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

const statusValues = <?= json_encode(
    $status_values,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

const categoryLabels = <?= json_encode(
    $category_labels,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

const categoryValues = <?= json_encode(
    $category_values,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

Chart.defaults.color = '#cbd5e1';
Chart.defaults.font.family = 'Poppins';

new Chart(document.getElementById('stockChart'), {
    type: 'doughnut',
    data: {
        labels: statusLabels,
        datasets: [{
            data: statusValues,
            backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
            borderColor: '#020617',
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 18,
                    usePointStyle: true
                }
            }
        }
    }
});

new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: categoryLabels,
        datasets: [{
            label: 'Number of Ingredients',
            data: categoryValues,
            backgroundColor: '#38bdf8',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                grid: { display: false }
            },
            y: {
                beginAtZero: true,
                ticks: { precision: 0 },
                grid: { color: '#1e293b' }
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

</body>
</html>
