
<?php
session_start();
require_once '../db.php';

/* Authentication */
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'kitchen' ||
    !isset($_SESSION['hotel_id'])
) {
    header("Location: ../login.php");
    exit();
}

$hotel_id = (int) $_SESSION['hotel_id'];
$supervisor_name = $_SESSION['username'] ?? 'Kitchen Supervisor';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* Hotel Information */
$stmt = $conn->prepare(
    "SELECT hotel_name FROM hotels WHERE id = ?"
);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$hotel = $stmt->get_result()->fetch_assoc();
$hotel_name = $hotel['hotel_name'] ?? 'DineFlow';
$stmt->close();

/* Fetch Hotel Inventory */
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

/* Calculate Analytics */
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

    /* Ingredients Requiring Attention */
    if ($status !== 'Available') {

        $attention_ingredients[] = [
            'id' => $ingredient['id'],
            'name' => $ingredient['ingredient_name'],
            'quantity' => $quantity,
            'minimum' => $minimum,
            'unit' => $ingredient['unit'],
            'status' => $status,
            'shortage' => max(0, $minimum - $quantity)
        ];
    }
}

/* Sort attention list: Out of Stock first */
usort($attention_ingredients, function ($a, $b) {
    if ($a['status'] === $b['status']) {
        return strcmp($a['name'], $b['name']);
    }

    return ($a['status'] === 'Out of Stock') ? -1 : 1;
});

/* Prepare Chart Data */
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
    <title>Inventory Analytics | DineFlow</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0f172a;
            color: #e5e7eb;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            background: #020617;
            padding: 28px 18px;
            border-right: 1px solid #1e293b;
            z-index: 999;
        }

        .brand {
            color: #38bdf8;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            overflow-wrap: anywhere;
            margin-bottom: 5px;
        }

        .brand-subtitle {
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin-bottom: 35px;
        }

        .nav-label {
            color: #64748b;
            font-size: 11px;
            margin: 20px 10px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a,
        .sidebar a:link,
        .sidebar a:visited {
            display: block;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #cbd5e1 !important;
            text-decoration: none !important;
            font-size: 13px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0c2538;
            color: #38bdf8 !important;
        }

        main {
            margin-left: 245px;
            width: calc(100% - 245px);
            min-height: 100vh;
            padding: 30px;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 25px;
            color: #f8fafc;
        }

        .page-header p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 5px;
        }

        .welcome {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 12px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 13px;
            padding: 22px;
        }

        .stat-card p {
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 29px;
            color: #f8fafc;
        }

        .stat-card.total { border-left: 4px solid #38bdf8; }
        .stat-card.available { border-left: 4px solid #22c55e; }
        .stat-card.low { border-left: 4px solid #f59e0b; }
        .stat-card.out { border-left: 4px solid #ef4444; }

        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .panel {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 13px;
            padding: 22px;
            min-width: 0;
        }

        .panel h3 {
            font-size: 15px;
            margin-bottom: 20px;
            color: #f8fafc;
        }

        .chart-container {
            position: relative;
            height: 280px;
        }

        .table-panel {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            color: #94a3b8;
            font-size: 11px;
            text-align: left;
            padding: 13px;
            border-bottom: 1px solid #334155;
        }

        td {
            padding: 14px 13px;
            font-size: 12px;
            border-bottom: 1px solid #334155;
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
        }

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            main {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand"><?= e($hotel_name) ?></div>
    <div class="brand-subtitle">KITCHEN OPERATIONS</div>

    <div class="nav-label">Workspace</div>

    <a href="kitchen_dashboard.php">◈ &nbsp; Kitchen Orders</a>
    <a href="ingredient_management.php">▣ &nbsp; Ingredient Management</a>
    <a href="inventory_analytics.php" class="active">▥ &nbsp; Inventory Analytics</a>

    <div class="nav-label">Account</div>
    <a href="../logout.php">↪ &nbsp; Logout</a>
</aside>

<main>

    <div class="page-header">
        <h1>Inventory Analytics</h1>
        <p>Monitor stock health and understand your ingredient distribution.</p>
        <div class="welcome">
            Hotel: <?= e($hotel_name) ?> |
            Supervisor: <?= e($supervisor_name) ?>
        </div>
    </div>

    <!-- KPI CARDS -->
    <section class="stats-grid">

        <div class="stat-card total">
            <p>Total Ingredients</p>
            <h2><?= $total_ingredients ?></h2>
        </div>

        <div class="stat-card available">
            <p>Available Stock</p>
            <h2><?= $available_stock ?></h2>
        </div>

        <div class="stat-card low">
            <p>Low Stock</p>
            <h2><?= $low_stock ?></h2>
        </div>

        <div class="stat-card out">
            <p>Out of Stock</p>
            <h2><?= $out_of_stock ?></h2>
        </div>

    </section>

    <!-- CHARTS -->
    <section class="charts-grid">

        <div class="panel">
            <h3>Stock Health Overview</h3>
            <div class="chart-container">
                <canvas id="stockChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <h3>Category-wise Ingredients</h3>
            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

    </section>

    <!-- ATTENTION TABLE -->
    <section class="panel table-panel">
        <h3>Ingredients Requiring Attention</h3>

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
    </section>

</main>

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
                borderColor: '#1e293b',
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
                    grid: { display: false },
                    ticks: { color: '#cbd5e1' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: '#334155' }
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
