
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();
require_once '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    header("Location: ../manager_login.php");
    exit;
}

if (!isset($_SESSION['hotel_id'])) {
    die("No hotel assigned to this manager!");
}

$hotel_id = (int)$_SESSION['hotel_id'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (empty($_SESSION['order_message'])) {
    $_SESSION['order_message'] = '';
}

$message = $_SESSION['order_message'];
$message_type = $_SESSION['order_message_type'] ?? 'success';
unset($_SESSION['order_message'], $_SESSION['order_message_type']);

function orderRedirect() {
    header("Location: view_order.php");
    exit;
}

function setOrderMessage($message, $type = 'success') {
    $_SESSION['order_message'] = $message;
    $_SESSION['order_message_type'] = $type;
}

/* Fetch hotel information */

$hotelStmt = $conn->prepare(
    "SELECT hotel_name FROM hotels WHERE id = ?"
);
$hotelStmt->bind_param("i", $hotel_id);
$hotelStmt->execute();
$hotel = $hotelStmt->get_result()->fetch_assoc();

if (!$hotel) {
    die("Hotel not found!");
}

/* Update order status */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        setOrderMessage("Invalid request. Please try again.", "error");
        orderRedirect();
    }

    $action = $_POST['action'] ?? '';

    try {

        if ($action === 'update_status') {

            $order_id = (int)($_POST['order_id'] ?? 0);
            $new_status = $_POST['status'] ?? '';

            $allowed_statuses = [
                'Pending',
                'Preparing',
                'Completed',
                'Cancelled'
            ];

            if ($order_id <= 0 || !in_array($new_status, $allowed_statuses, true)) {
                throw new Exception("Invalid order or status.");
            }

            $stmt = $conn->prepare("
                UPDATE orders
                SET status = ?, order_status = ?
                WHERE id = ? AND hotel_id = ?
            ");

            $stmt->bind_param(
                "ssii",
                $new_status,
                $new_status,
                $order_id,
                $hotel_id
            );

            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                setOrderMessage("Order status updated successfully.");
            } else {
                $check = $conn->prepare(
                    "SELECT id FROM orders WHERE id = ? AND hotel_id = ?"
                );
                $check->bind_param("ii", $order_id, $hotel_id);
                $check->execute();

                if ($check->get_result()->num_rows > 0) {
                    setOrderMessage("Order status is already up to date.");
                } else {
                    throw new Exception("Order not found.");
                }
            }
        }

        /* Delete order and its items */

        elseif ($action === 'delete_order') {

            $order_id = (int)($_POST['order_id'] ?? 0);

            if ($order_id <= 0) {
                throw new Exception("Invalid order.");
            }

            $conn->begin_transaction();

            $check = $conn->prepare("
                SELECT id
                FROM orders
                WHERE id = ? AND hotel_id = ?
                FOR UPDATE
            ");
            $check->bind_param("ii", $order_id, $hotel_id);
            $check->execute();

            if ($check->get_result()->num_rows === 0) {
                throw new Exception("Order not found.");
            }

            $deleteItems = $conn->prepare("
                DELETE oi
                FROM order_items oi
                INNER JOIN orders o ON oi.order_id = o.id
                WHERE o.id = ? AND o.hotel_id = ?
            ");
            $deleteItems->bind_param("ii", $order_id, $hotel_id);
            $deleteItems->execute();

            $deleteOrder = $conn->prepare("
                DELETE FROM orders
                WHERE id = ? AND hotel_id = ?
            ");
            $deleteOrder->bind_param("ii", $order_id, $hotel_id);
            $deleteOrder->execute();

            $conn->commit();

            setOrderMessage("Order deleted successfully.");
        }

        else {
            throw new Exception("Invalid action.");
        }

    } catch (Exception $ex) {

        if ($conn->errno) {
            try {
                $conn->rollback();
            } catch (Exception $rollbackError) {
                // Transaction may already be closed.
            }
        }

        setOrderMessage($ex->getMessage(), "error");
    }

    orderRedirect();
}

/* Fetch orders */

$sql = "
    SELECT
        o.*,
        u.username AS customer_name,
        rt.table_number,
        ts.session_status
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN table_sessions ts ON o.table_session_id = ts.id
    LEFT JOIN restaurant_tables rt ON ts.table_id = rt.id
    WHERE o.hotel_id = ?
    ORDER BY o.order_date DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

/* Fetch items for each order */

$itemsByOrder = [];

if (!empty($orders)) {

    $itemStmt = $conn->prepare("
        SELECT
            oi.order_id,
            m.item_name,
            m.image,
            oi.quantity,
            oi.price
        FROM order_items oi
        INNER JOIN orders o ON oi.order_id = o.id
        INNER JOIN menu m ON oi.menu_id = m.id
        WHERE o.hotel_id = ?
        ORDER BY oi.id ASC
    ");

    $itemStmt->bind_param("i", $hotel_id);
    $itemStmt->execute();

    $itemResult = $itemStmt->get_result();

    while ($item = $itemResult->fetch_assoc()) {
        $itemsByOrder[$item['order_id']][] = $item;
    }
}

$total_orders = count($orders);
$pending_count = 0;
$preparing_count = 0;
$completed_count = 0;

foreach ($orders as $order) {
    $status = $order['status'] ?: $order['order_status'];

    if ($status === 'Pending') {
        $pending_count++;
    } elseif ($status === 'Preparing') {
        $preparing_count++;
    } elseif ($status === 'Completed') {
        $completed_count++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Orders | <?= e($hotel['hotel_name']); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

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
    display: flex;
    min-height: 100vh;
}

/* Sidebar - same as Manager Dashboard */

.sidebar {
    width: 220px;
    background: #020617;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100%;
    overflow-y: auto;
}

.sidebar h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 40px;
    font-size: 21px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin-bottom: 18px;
}

.sidebar ul li a {
    display: block;
    color: #cbd5f5;
    text-decoration: none;
    padding: 10px 12px;
    border-radius: 8px;
    transition: 0.3s;
    font-size: 14px;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #1e293b;
    color: #38bdf8;
}

/* Main content */

.main-content {
    margin-left: 220px;
    padding: 40px 25px;
    flex: 1;
    min-width: 0;
}

header h1 {
    color: #38bdf8;
    font-size: 2rem;
}

header p {
    color: #94a3b8;
    margin-top: 5px;
}

/* Summary cards */

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.card {
    background: #020617;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.card h3 {
    color: #38bdf8;
    margin-bottom: 12px;
    font-size: 15px;
}

.card p {
    font-size: 1.5rem;
    font-weight: 600;
    color: #e5e7eb;
}

.card span {
    font-size: 0.85rem;
    color: #94a3b8;
}

/* Alerts */

.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-top: 22px;
    font-size: 14px;
}

.alert.success {
    background: #064e3b;
    color: #a7f3d0;
}

.alert.error {
    background: #7f1d1d;
    color: #fecaca;
}

/* Order cards */

.order-card {
    background: #020617;
    padding: 22px;
    border-radius: 12px;
    margin-top: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 20px;
}

.order-header h2 {
    color: #38bdf8;
    font-size: 18px;
    margin-bottom: 10px;
}

.order-info {
    color: #cbd5e1;
    font-size: 13px;
    line-height: 2;
}

.order-info strong {
    color: #e5e7eb;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
}

.status.Pending {
    background: #713f12;
    color: #fde68a;
}

.status.Preparing {
    background: #0c4a6e;
    color: #7dd3fc;
}

.status.Completed {
    background: #064e3b;
    color: #6ee7b7;
}

.status.Cancelled {
    background: #7f1d1d;
    color: #fecaca;
}

/* Ordered items */

.items-heading {
    color: #38bdf8;
    font-size: 15px;
    margin-bottom: 12px;
}

.item-box {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #1e293b;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.item-box img {
    width: 70px;
    height: 65px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.item-placeholder {
    width: 70px;
    height: 65px;
    flex-shrink: 0;
    background: #334155;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.item-details {
    flex: 1;
    min-width: 0;
    font-size: 13px;
    color: #cbd5e1;
    line-height: 1.9;
    overflow-wrap: anywhere;
}

.item-details strong {
    color: #e5e7eb;
    font-size: 14px;
}

.item-total {
    color: #38bdf8;
    font-weight: 600;
}

/* Order total */

.order-total {
    text-align: right;
    margin-top: 18px;
    padding-top: 15px;
    border-top: 1px solid #1e293b;
    color: #94a3b8;
    font-size: 13px;
}

.order-total strong {
    color: #38bdf8;
    font-size: 18px;
    margin-left: 8px;
}

/* Status controls */

.order-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 20px;
}

.status-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.status-form select {
    padding: 9px 12px;
    border-radius: 8px;
    background: #1e293b;
    color: #e5e7eb;
    border: 1px solid #334155;
    outline: none;
}

.status-form select:focus {
    border-color: #38bdf8;
}

/* Buttons */

.btn {
    display: inline-block;
    padding: 10px 18px;
    background: #38bdf8;
    color: #020617;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: 0.3s;
}

.btn:hover {
    background: #0ea5e9;
}

.delete-btn {
    padding: 10px 16px;
    background: #7f1d1d;
    color: #fecaca;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
}

.delete-btn:hover {
    background: #991b1b;
}

/* Empty state */

.empty-card {
    background: #020617;
    padding: 45px 20px;
    border-radius: 12px;
    margin-top: 30px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.empty-card h2 {
    color: #38bdf8;
    font-size: 20px;
    margin-bottom: 10px;
}

.empty-card p {
    color: #94a3b8;
    font-size: 14px;
}

/* Responsive */

@media(max-width: 768px) {
    body {
        display: block;
    }

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 18px 15px;
    }

    .sidebar h2 {
        margin-bottom: 18px;
    }

    .sidebar ul {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .sidebar ul li {
        margin-bottom: 0;
    }

    .sidebar ul li a {
        font-size: 12px;
        padding: 9px;
    }

    .main-content {
        margin-left: 0;
        padding: 25px 18px;
    }

    header h1 {
        font-size: 1.6rem;
    }

    .order-header {
        flex-direction: column;
    }

    .order-actions {
        align-items: stretch;
    }

    .status-form {
        width: 100%;
    }

    .status-form select {
        flex: 1;
        min-width: 0;
    }
}

@media(max-width: 420px) {
    .cards {
        grid-template-columns: 1fr;
    }

    .order-card {
        padding: 17px;
    }

    .item-box {
        align-items: flex-start;
    }

    .item-box img,
    .item-placeholder {
        width: 55px;
        height: 55px;
    }
}
</style>
</head>

<body>

<!-- Manager Sidebar -->

<div class="sidebar">

    <h2><?= e($hotel['hotel_name']); ?></h2>

    <ul>
        <li><a href="manager_dashboard.php">🏠 Dashboard</a></li>
        <li><a href="view_order.php" class="active">📦 View Orders</a></li>
        <li><a href="manager_menu.php">🍽 Manage Menu</a></li>
        <li><a href="manage_tables.php">🪑 Manage Tables</a></li>
        <li><a href="manage_kitchen.php">👨‍🍳 Manage Kitchen</a></li>
        <li><a href="manager_inventory.php">📋 Ingredients</a></li>
        <li><a href="manager_inventory_analytics.php">📊 Inventory Analytics</a></li>
        <li><a href="manager_profile.php">👤 Profile</a></li>
        <li><a href="../logout.php">🔒 Logout</a></li>
    </ul>

</div>

<!-- Main Content -->

<div class="main-content">

    <header>
        <h1>📦 Orders Received</h1>
        <p>View and manage customer orders for your restaurant.</p>
    </header>

    <?php if ($message !== ''): ?>
        <div class="alert <?= e($message_type); ?>">
            <?= e($message); ?>
        </div>
    <?php endif; ?>

    <!-- Order Summary -->

    <section class="cards">

        <div class="card">
            <h3>Total Orders</h3>
            <p><?= $total_orders; ?></p>
            <span>All received orders</span>
        </div>

        <div class="card">
            <h3>Pending Orders</h3>
            <p><?= $pending_count; ?></p>
            <span>Waiting for preparation</span>
        </div>

        <div class="card">
            <h3>Preparing Orders</h3>
            <p><?= $preparing_count; ?></p>
            <span>Currently being prepared</span>
        </div>

        <div class="card">
            <h3>Completed Orders</h3>
            <p><?= $completed_count; ?></p>
            <span>Preparation completed</span>
        </div>

    </section>

    <!-- Orders List -->

    <?php if (!empty($orders)): ?>

        <?php foreach ($orders as $row): ?>

            <?php
            $order_id = (int)$row['id'];
            $current_status = $row['status'] ?: $row['order_status'];

            $allowed_statuses = [
                'Pending',
                'Preparing',
                'Completed',
                'Cancelled'
            ];

            if (!in_array($current_status, $allowed_statuses, true)) {
                $current_status = 'Pending';
            }

            $items = $itemsByOrder[$order_id] ?? [];
            ?>

            <div class="order-card">

                <div class="order-header">

                    <div>
                        <h2>Order #<?= $order_id; ?></h2>

                        <div class="order-info">
                            Customer:
                            <strong><?= e($row['customer_name'] ?? 'Guest'); ?></strong>
                            <br>

                            Table:
                            <strong>
                                <?= !empty($row['table_number'])
                                    ? 'Table ' . e($row['table_number'])
                                    : 'Online / No Table'; ?>
                            </strong>
                            <br>

                            Date:
                            <strong><?= e($row['order_date']); ?></strong>
                        </div>
                    </div>

                    <span class="status <?= e($current_status); ?>">
                        <?= e($current_status); ?>
                    </span>

                </div>

                <h4 class="items-heading">Items Ordered</h4>

                <?php if (!empty($items)): ?>

                    <?php foreach ($items as $item): ?>

                        <div class="item-box">

                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="../uploads/<?= rawurlencode(basename($item['image'])); ?>"
                                    alt="<?= e($item['item_name']); ?>"
                                    onerror="this.style.display='none';"
                                >
                            <?php else: ?>
                                <div class="item-placeholder">🍽️</div>
                            <?php endif; ?>

                            <div class="item-details">

                                <strong><?= e($item['item_name']); ?></strong>
                                <br>

                                Quantity: <?= (int)$item['quantity']; ?> |
                                Price: ₹<?= number_format((float)$item['price'], 2); ?>
                                <br>

                                <span class="item-total">
                                    Item Total:
                                    ₹<?= number_format(
                                        (int)$item['quantity'] * (float)$item['price'],
                                        2
                                    ); ?>
                                </span>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="order-info">No items found for this order.</p>

                <?php endif; ?>

                <div class="order-total">
                    Order Total:
                    <strong>₹<?= number_format((float)$row['total_amount'], 2); ?></strong>
                </div>

                <div class="order-actions">

                    <form method="POST" class="status-form">

                        <input type="hidden" name="csrf_token"
                               value="<?= e($_SESSION['csrf_token']); ?>">

                        <input type="hidden" name="action" value="update_status">

                        <input type="hidden" name="order_id" value="<?= $order_id; ?>">

                        <select name="status" aria-label="Update order status">

                            <?php foreach ($allowed_statuses as $status): ?>
                                <option value="<?= e($status); ?>"
                                    <?= $current_status === $status ? 'selected' : ''; ?>>
                                    <?= e($status); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                        <button type="submit" class="btn">
                            Update Status
                        </button>

                    </form>

                    <form method="POST"
                          onsubmit="return confirm('Are you sure you want to delete Order #<?= $order_id; ?>? This action cannot be undone.');">

                        <input type="hidden" name="csrf_token"
                               value="<?= e($_SESSION['csrf_token']); ?>">

                        <input type="hidden" name="action" value="delete_order">

                        <input type="hidden" name="order_id" value="<?= $order_id; ?>">

                        <button type="submit" class="delete-btn">
                            Delete Order
                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty-card">
            <h2>No Orders Found</h2>
            <p>Customer orders will appear here when they are placed.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
