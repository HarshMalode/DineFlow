
<?php
session_start();
require_once '../db.php';

/* Authentication & Hotel Access */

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

if (empty($_SESSION['kitchen_csrf'])) {
    $_SESSION['kitchen_csrf'] = bin2hex(random_bytes(32));
}

$message = '';
$error = '';

$hotel_id = (int) $_SESSION['hotel_id'];

$stmt = $conn->prepare("SELECT hotel_name FROM hotels WHERE id = ?");
$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$result = $stmt->get_result();
$hotel = $result->fetch_assoc();

$hotel_name = $hotel['hotel_name'] ?? 'DineFlow';

$stmt->close();

/* Update Order Status */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {

    $order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $new_status = $_POST['new_status'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';

    $allowed_statuses = ['Pending', 'Preparing', 'Completed'];

    if (
        !is_string($csrf_token) ||
        !hash_equals($_SESSION['kitchen_csrf'], $csrf_token)
    ) {
        $error = "Invalid request. Please refresh the page.";

    } elseif (!$order_id || !in_array($new_status, $allowed_statuses, true)) {
        $error = "Invalid order or status.";

    } else {

        $stmt_update = $conn->prepare("
            UPDATE orders
            SET status = ?, order_status = ?
            WHERE id = ?
              AND hotel_id = ?
              AND order_status IN ('Pending', 'Preparing')
        ");

        if ($stmt_update) {

            $stmt_update->bind_param(
                "ssii",
                $new_status,
                $new_status,
                $order_id,
                $hotel_id
            );

            if ($stmt_update->execute() && $stmt_update->affected_rows > 0) {
                $message = "Order status updated successfully.";
            } else {
                $error = "Order could not be updated. It may already be completed or unavailable.";
            }

            $stmt_update->close();

        } else {
            $error = "Unable to process the status update.";
        }
    }
}

/* Fetch Hotel Orders */

$sql = "
    SELECT
        o.id,
        o.user_id,
        o.hotel_id,
        o.table_session_id,
        o.total_amount,
        o.order_status,
        o.order_date,
        u.username AS customer_name,
        rt.table_number
    FROM orders o

    LEFT JOIN users u
        ON o.user_id = u.id

    LEFT JOIN table_sessions ts
        ON o.table_session_id = ts.id

    LEFT JOIN restaurant_tables rt
        ON ts.table_id = rt.id

    WHERE o.hotel_id = ?

    ORDER BY
        CASE o.order_status
            WHEN 'Pending' THEN 1
            WHEN 'Preparing' THEN 2
            WHEN 'Completed' THEN 3
            WHEN 'Cancelled' THEN 4
            ELSE 5
        END,
        o.order_date DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();

$result = $stmt->get_result();

$orders = [
    'Pending' => [],
    'Preparing' => [],
    'Completed' => [],
    'Cancelled' => []
];

while ($order = $result->fetch_assoc()) {

    $order_status = $order['order_status'] ?? 'Pending';

    if (!isset($orders[$order_status])) {
        $order_status = 'Pending';
    }

    $order['items'] = [];

    $items_stmt = $conn->prepare("
        SELECT
            m.item_name,
            m.image,
            oi.quantity,
            oi.price
        FROM order_items oi
        INNER JOIN menu m
            ON oi.menu_id = m.id
        WHERE oi.order_id = ?
          AND m.hotel_id = ?
    ");

    $items_stmt->bind_param(
        "ii",
        $order['id'],
        $hotel_id
    );

    $items_stmt->execute();

    $items_result = $items_stmt->get_result();

    while ($item = $items_result->fetch_assoc()) {
        $order['items'][] = $item;
    }

    $items_stmt->close();

    $orders[$order_status][] = $order;
}

$stmt->close();

$total_orders = array_sum(array_map('count', $orders));

/* Priority Order Management */

$priority_counts = [
    'Normal' => 0,
    'High' => 0,
    'Delayed' => 0
];

foreach (['Pending', 'Preparing'] as $active_status) {

    foreach ($orders[$active_status] as &$order) {

        $order_timestamp = strtotime($order['order_date']);
        $current_timestamp = time();

        $waiting_minutes = $order_timestamp
            ? max(0, (int) floor(($current_timestamp - $order_timestamp) / 60))
            : 0;

        $order['waiting_minutes'] = $waiting_minutes;

        if ($waiting_minutes > 20) {
            $order['priority'] = 'Delayed';
        } elseif ($waiting_minutes > 10) {
            $order['priority'] = 'High';
        } else {
            $order['priority'] = 'Normal';
        }

        $priority_counts[$order['priority']]++;
    }

    unset($order);

    // Oldest waiting orders appear first.
    usort($orders[$active_status], function ($a, $b) {
        return $b['waiting_minutes'] <=> $a['waiting_minutes'];
    });
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>DineFlow | Kitchen Dashboard</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #0f172a;
    color: #e2e8f0;
}

<!-- SIDEBAR -->

.sidebar {
    width: 245px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #020617;
    padding: 28px 18px;
    border-right: 1px solid #1e293b;
    overflow-y: auto;
    z-index: 1000;
}

.brand {
    font-size: 21px;
    font-weight: 700;
    color: #38bdf8;
    text-align: center;
    margin-bottom: 8px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.brand-subtitle {
    text-align: center;
    color: #64748b;
    font-size: 12px;
    margin-bottom: 38px;
    letter-spacing: 1px;
}

.nav-label {
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    margin: 20px 12px 12px;
    letter-spacing: 1px;
}

.sidebar a {
    display: block;
    width: 100%;
    text-decoration: none;
    color: #94a3b8;
    padding: 13px 15px;
    border-radius: 9px;
    margin-bottom: 8px;
    transition: 0.2s;
}

.sidebar a.active,
.sidebar a:hover {
    background: #0c2538;
    color: #38bdf8;
}


/* MAIN CONTENT */

.main {
    margin-left: 245px;
    width: calc(100% - 245px);
    min-height: 100vh;
    padding: 30px;
    position: relative;
}


.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.page-title h1 {
    font-size: 27px;
    color: #f8fafc;
    margin-bottom: 6px;
}

.page-title p {
    color: #94a3b8;
    font-size: 14px;
}

.profile {
    background: #1e293b;
    border: 1px solid #334155;
    padding: 11px 16px;
    border-radius: 10px;
    color: #e2e8f0;
    font-size: 13px;
}

/* SUMMARY */

.summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 16px;
    margin-bottom: 30px;
}

.summary-card {
    background: #111c30;
    border: 1px solid #26354b;
    padding: 20px;
    border-radius: 13px;
}

.summary-card p {
    color: #94a3b8;
    font-size: 13px;
    margin-bottom: 12px;
}

.summary-card h2 {
    font-size: 29px;
    color: #f8fafc;
}

.summary-card.pending {
    border-left: 4px solid #facc15;
}

.summary-card.preparing {
    border-left: 4px solid #38bdf8;
}

.summary-card.completed {
    border-left: 4px solid #22c55e;
}

.summary-card.total {
    border-left: 4px solid #a78bfa;
}

/* ALERTS */

.alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 14px;
}

.success {
    background: #052e24;
    color: #86efac;
    border: 1px solid #166534;
}

.danger {
    background: #450a0a;
    color: #fca5a5;
    border: 1px solid #991b1b;
}

/* ORDER SECTIONS */

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.section-heading h2 {
    font-size: 19px;
    color: #f8fafc;
}

.count {
    background: #1e293b;
    color: #cbd5e1;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 12px;
}

.order-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 17px;
    margin-bottom: 35px;
}

.order-card {
    background: #111c30;
    border: 1px solid #26354b;
    border-radius: 13px;
    padding: 19px;
    transition: 0.2s;
}

.order-card:hover {
    border-color: #38bdf8;
    transform: translateY(-2px);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.order-number {
    font-size: 17px;
    font-weight: 700;
    color: #f8fafc;
}

.status {
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.status.Pending {
    background: #422f08;
    color: #facc15;
}

.status.Preparing {
    background: #082f49;
    color: #7dd3fc;
}

.status.Completed {
    background: #052e24;
    color: #86efac;
}

.status.Cancelled {
    background: #450a0a;
    color: #fca5a5;
}

.order-info {
    background: #0b1425;
    padding: 12px;
    border-radius: 9px;
    margin-bottom: 17px;
}

.order-info p {
    font-size: 13px;
    color: #94a3b8;
    margin-bottom: 7px;
}

.order-info p:last-child {
    margin-bottom: 0;
}

.order-info strong {
    color: #e2e8f0;
}

.items-title {
    font-size: 13px;
    color: #94a3b8;
    margin-bottom: 10px;
}

.item-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #26354b;
    font-size: 13px;
}

.item-row:last-child {
    border-bottom: none;
}

.item-name {
    color: #e2e8f0;
}

.item-quantity {
    color: #94a3b8;
    white-space: nowrap;
}

.order-total {
    display: flex;
    justify-content: space-between;
    border-top: 1px solid #334155;
    padding-top: 13px;
    margin-top: 12px;
    font-size: 14px;
}

.order-total strong {
    color: #38bdf8;
}

/* STATUS UPDATE */

.update-form {
    margin-top: 18px;
    display: flex;
    gap: 9px;
}

.update-form select {
    flex: 1;
    min-width: 0;
    padding: 10px;
    border-radius: 8px;
    background: #020617;
    color: #e2e8f0;
    border: 1px solid #334155;
}

.update-form button {
    padding: 10px 13px;
    background: #38bdf8;
    color: #020617;
    font-weight: 700;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.update-form button:hover {
    background: #7dd3fc;
}

.completed-note {
    margin-top: 17px;
    padding: 10px;
    border-radius: 8px;
    background: #052e24;
    color: #86efac;
    text-align: center;
    font-size: 13px;
}

.empty-state {
    background: #111c30;
    border: 1px dashed #334155;
    border-radius: 12px;
    padding: 25px;
    color: #94a3b8;
    text-align: center;
    margin-bottom: 30px;
}

/* RESPONSIVE */

@media (max-width: 950px) {

    .sidebar {
        width: 190px;
    }

    .main {
        margin-left: 190px;
        padding: 22px;
    }

    .summary {
        grid-template-columns: repeat(2, 1fr);
    }
}


@media (max-width: 950px) {
    .sidebar {
        width: 190px;
    }

    .main {
        margin-left: 190px;
        width: calc(100% - 190px);
        padding: 22px;
    }
}

@media (max-width: 650px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        width: 100%;
        padding: 18px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .summary {
        grid-template-columns: repeat(2, 1fr);
    }

    .order-grid {
        grid-template-columns: 1fr;
    }
}

/* ORDER PRIORITY */

.priority {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 12px;
}

.priority.Normal {
    background: #052e24;
    color: #86efac;
}

.priority.High {
    background: #422f08;
    color: #facc15;
}

.priority.Delayed {
    background: #450a0a;
    color: #fca5a5;
    border: 1px solid #991b1b;
}

.waiting-time {
    color: #cbd5e1;
    font-size: 12px;
    margin-bottom: 12px;
}

.order-card.delayed {
    border-color: #ef4444;
    box-shadow: 0 0 12px rgba(239, 68, 68, 0.10);
}

.order-card.high-priority {
    border-color: #eab308;
}

/* SIDEBAR LINK COLORS */

.sidebar a,
.sidebar a:link,
.sidebar a:visited {
    color: #cbd5e1 !important;
    text-decoration: none !important;
}

.sidebar a:hover,
.sidebar a:focus {
    color: #38bdf8 !important;
    background: #0c2538;
    text-decoration: none !important;
}

.sidebar a.active {
    color: #38bdf8 !important;
    background: #0c2538;
    text-decoration: none !important;
}

.sidebar a,
.sidebar a:link,
.sidebar a:visited,
.sidebar a:active {
    color: #cbd5e1 !important;
    text-decoration: none !important;
}

.sidebar a:hover,
.sidebar a.active {
    color: #38bdf8 !important;
    background: #0c2538 !important;
}
</style>

</head>

<body>


<aside class="sidebar" style="
    position:fixed !important;
    top:0 !important;
    left:0 !important;
    width:245px !important;
    height:100vh !important;
    background:#020617 !important;
    padding:28px 18px !important;
    border-right:1px solid #1e293b !important;
    z-index:9999 !important;
    display:block !important;
">
    <div class="brand">
        <?= e($hotel_name) ?>
    </div>

    <div class="brand-subtitle">KITCHEN OPERATIONS</div>

    <div class="nav-label">Workspace</div>

    <a href="kitchen_dashboard.php" class="active">
        ◈ &nbsp; Kitchen Orders
    </a>

    <a href="ingredient_management.php">
        ◈ &nbsp; Ingredient Management
    </a>

    <a href="inventory_analytics.php">▥ &nbsp; Inventory Analytics</a>
    <div class="nav-label">Account</div>

    <a href="../logout.php">
        ↪ &nbsp; Logout
    </a>
</aside>

<main style="
    margin-left:245px !important;
    width:calc(100% - 245px) !important;
    min-height:100vh;
    padding:30px;
    position:relative;">

    <header class="topbar">

        <div class="page-title">
            <h1>Kitchen Dashboard</h1>
            <p>Monitor incoming orders and manage food preparation.</p>
        </div>

        <div class="profile">
            Kitchen Supervisor: <strong><?php echo e($supervisor_name); ?></strong>
        </div>

    </header>

    <?php if ($message): ?>
        <div class="alert success"><?php echo e($message); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert danger"><?php echo e($error); ?></div>
    <?php endif; ?>

   <!-- SUMMARY CARDS -->

    <section class="summary">

        <div class="summary-card total">
            <p>Total Orders</p>
            <h2><?php echo $total_orders; ?></h2>
        </div>

        <div class="summary-card pending">
            <p>Pending Orders</p>
            <h2><?php echo count($orders['Pending']); ?></h2>
        </div>

        <div class="summary-card preparing">
            <p>Preparing Orders</p>
            <h2><?php echo count($orders['Preparing']); ?></h2>
        </div>

        <div class="summary-card completed">
            <p>Completed Orders</p>
            <h2><?php echo count($orders['Completed']); ?></h2>
        </div>

        <div class="summary-card total">
            <p>Normal Priority</p>
            <h2><?= $priority_counts['Normal'] ?></h2>
        </div>

        <div class="summary-card pending">
            <p>High Priority</p>
            <h2><?= $priority_counts['High'] ?></h2>
        </div>

        <div class="summary-card completed">
            <p>Delayed Orders</p>
            <h2><?= $priority_counts['Delayed'] ?></h2>
        </div>
    </section>

    <?php
    $sections = [
        'Pending' => 'Pending Orders',
        'Preparing' => 'Currently Preparing',
        'Completed' => 'Completed Orders',
        'Cancelled' => 'Cancelled Orders'
    ];
    ?>

    <?php foreach ($sections as $status => $heading): ?>

        <section>

            <div class="section-heading">
                <h2><?php echo e($heading); ?></h2>
                <span class="count">
                    <?php echo count($orders[$status]); ?> Orders
                </span>
            </div>

            <?php if (count($orders[$status]) > 0): ?>

                <div class="order-grid">

                    <?php foreach ($orders[$status] as $order): ?>

                        <article class="order-card <?php
                            echo ($order['priority'] ?? '') === 'Delayed'
                                ? 'delayed'
                                : (($order['priority'] ?? '') === 'High' ? 'high-priority' : '');
                        ?>">

                            <div class="order-header">

                                <div class="order-number">
                                    Order #<?php echo (int)$order['id']; ?>
                                </div>

                                <span class="status <?php echo e($status); ?>">
                                    <?php echo e($status); ?>
                                </span>

                            </div>

                            <?php if (in_array($status, ['Pending', 'Preparing'], true)): ?>

                                <div class="priority <?= e($order['priority']) ?>">
                                    <?= e($order['priority']) ?> Priority
                                </div>

                                <p class="waiting-time">
                                    Waiting for:
                                    <strong><?= (int)$order['waiting_minutes'] ?> minutes</strong>
                                </p>

                            <?php endif; ?>

                            <div class="order-info">

                                <p>
                                    Table:
                                    <strong>
                                        <?php
                                        echo !empty($order['table_number'])
                                            ? 'Table ' . e($order['table_number'])
                                            : 'Online / No Table';
                                        ?>
                                    </strong>
                                </p>

                                <p>
                                    Customer:
                                    <strong>
                                        <?php echo e($order['customer_name'] ?? 'Guest'); ?>
                                    </strong>
                                </p>

                                <p>
                                    Order Time:
                                    <strong>
                                        <?php echo e($order['order_date']); ?>
                                    </strong>
                                </p>

                            </div>

                            <div class="items-title">ORDER ITEMS</div>

                            <?php if (!empty($order['items'])): ?>

                                <?php foreach ($order['items'] as $item): ?>

                                    <div class="item-row">

                                        <span class="item-name">
                                            <?php echo e($item['item_name']); ?>
                                        </span>

                                        <span class="item-quantity">
                                            Qty: <?php echo (int)$item['quantity']; ?>
                                        </span>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <p class="item-name">No order items found.</p>

                            <?php endif; ?>

                            <div class="order-total">

                                <span>Order Total</span>

                                <strong>
                                    ₹<?php echo number_format((float)$order['total_amount'], 2); ?>
                                </strong>

                            </div>

                            <?php if (in_array($status, ['Pending', 'Preparing'], true)): ?>

                                <form method="POST" class="update-form">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo e($_SESSION['kitchen_csrf']); ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="order_id"
                                        value="<?php echo (int)$order['id']; ?>"
                                    >

                                    <select name="new_status" required>

                                        <?php if ($status === 'Pending'): ?>
                                            <option value="Preparing">Start Preparing</option>
                                        <?php else: ?>
                                            <option value="Preparing">Continue Preparing</option>
                                        <?php endif; ?>

                                        <option value="Completed">Mark Completed</option>

                                    </select>

                                    <button type="submit" name="update_status">
                                        Update
                                    </button>

                                </form>

                            <?php elseif ($status === 'Completed'): ?>

                                <div class="completed-note">
                                    ✓ Preparation Completed
                                </div>

                            <?php else: ?>

                                <div class="completed-note">
                                    Order Cancelled
                                </div>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-state">
                    No <?php echo strtolower(e($heading)); ?> at the moment.
                </div>

            <?php endif; ?>

        </section>

    <?php endforeach; ?>

</main>

</body>
</html>
