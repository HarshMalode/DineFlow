
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /DineFlow/login.php");
    exit;
}

include '../db.php';

$user_id = (int) $_SESSION['user_id'];

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle secure order item deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item'])) {

    $order_item_id = filter_input(
        INPUT_POST,
        'delete_item',
        FILTER_VALIDATE_INT
    );

    $csrf_token = $_POST['csrf_token'] ?? '';

    if (
        !$order_item_id ||
        !is_string($csrf_token) ||
        !hash_equals($_SESSION['csrf_token'], $csrf_token)
    ) {
        exit("Invalid request. Please try again.");
    }

    try {
        $conn->begin_transaction();

        // Verify ownership and pending order status
        $stmt = $conn->prepare("
            SELECT oi.id, oi.order_id
            FROM order_items oi
            INNER JOIN orders o ON oi.order_id = o.id
            WHERE oi.id = ?
              AND o.user_id = ?
              AND o.status = 'Pending'
              AND o.order_status = 'Pending'
            FOR UPDATE
        ");

        $stmt->bind_param("ii", $order_item_id, $user_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            throw new Exception("Item cannot be deleted.");
        }

        $item = $result->fetch_assoc();
        $order_id = (int) $item['order_id'];

        // Delete selected item
        $delete_stmt = $conn->prepare("
            DELETE FROM order_items
            WHERE id = ?
        ");

        $delete_stmt->bind_param("i", $order_item_id);
        $delete_stmt->execute();

        // Recalculate remaining order total
        $total_stmt = $conn->prepare("
            SELECT
                COALESCE(SUM(quantity * price), 0) AS new_total,
                COUNT(*) AS item_count
            FROM order_items
            WHERE order_id = ?
        ");

        $total_stmt->bind_param("i", $order_id);
        $total_stmt->execute();

        $totals = $total_stmt->get_result()->fetch_assoc();

        if ((int) $totals['item_count'] === 0) {

            // Delete order if no items remain
            $remove_order = $conn->prepare("
                DELETE FROM orders
                WHERE id = ?
                  AND user_id = ?
                  AND status = 'Pending'
                  AND order_status = 'Pending'
            ");

            $remove_order->bind_param("ii", $order_id, $user_id);
            $remove_order->execute();

        } else {

            // Update remaining order amount
            $update_stmt = $conn->prepare("
                UPDATE orders
                SET total_amount = ?
                WHERE id = ?
                  AND user_id = ?
            ");

            $update_stmt->bind_param(
                "dii",
                $totals['new_total'],
                $order_id,
                $user_id
            );

            $update_stmt->execute();
        }

        $conn->commit();

        header("Location: orders.php?deleted=1");
        exit;

    } catch (Throwable $e) {

        $conn->rollback();

        error_log("DineFlow deletion error: " . $e->getMessage());

        exit("Unable to remove this item. Please try again.");
    }
}

// Fetch all orders of this user
$stmt = $conn->prepare("
    SELECT o.*, h.hotel_name
    FROM orders o
    JOIN hotels h ON o.hotel_id = h.id
    WHERE o.user_id = ?
    ORDER BY o.id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$query = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders | DineFlow</title>

<link rel="stylesheet" href="../assets/css/customer.css">

<style>
.order-items {
    margin-top: 10px;
    border-collapse: collapse;
    width: 100%;
}

.order-items th,
.order-items td {
    border: 1px solid #ccc;
    padding: 8px 10px;
    font-size: 14px;
    text-align: left;
}

.order-items th {
    background: #f3f4f6;
    color: #000;
}

.card {
    background: #020617;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    color: #e5e7eb;
}

.card h3 {
    margin-bottom: 5px;
}

.card p,
.card span,
.card small {
    display: block;
    margin-bottom: 5px;
}

.card table {
    margin-top: 10px;
    background: #1e293b;
    border-radius: 8px;
    overflow: hidden;
}

.card table th,
.card table td {
    background: #1e293b;
    color: #e5e7eb;
    border: 1px solid #334155;
}

.card table th {
    background: #0ea5e9;
    color: #fff;
}

.delete-item-btn {
    padding: 4px 8px;
    border-radius: 6px;
    background: #ef4444;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 12px;
}

.delete-item-btn:hover {
    background: #dc2626;
}

.sidebar {
    width: 200px;
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    background: #020617;
    padding: 20px;
}

.sidebar h2 {
    color: #38bdf8;
    text-align: center;
    margin-bottom: 40px;
}

.sidebar ul {
    list-style: none;
}

.sidebar ul li {
    margin-bottom: 12px;
}

.sidebar ul li a {
    color: #cbd5f5;
    text-decoration: none;
    padding: 8px;
    display: block;
    border-radius: 8px;
}

.sidebar ul li a.active,
.sidebar ul li a:hover {
    background: #1e293b;
    color: #38bdf8;
}

.main-content {
    margin-left: 220px;
    padding: 40px;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>DineFlow</h2>

    <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="hotels.php">🏨 Hotels</a></li>
        <li><a href="menu.php">🍽 View Menu</a></li>
        <li><a class="active" href="orders.php">📦 My Orders</a></li>
        <li><a href="profile.php">👤 Profile</a></li>
        <li><a href="/DineFlow/logout.php">🔒 Logout</a></li>
    </ul>
</div>

<div class="main-content">

<header>
    <h1>My Orders</h1>
    <p>Track your food orders</p>
</header>

<section class="cards">

<?php if ($query->num_rows > 0): ?>

    <?php while ($row = $query->fetch_assoc()): ?>

        <div class="card">

            <h3>
                <?php echo htmlspecialchars($row['hotel_name']); ?>
            </h3>

            <p>
                <strong>
                    Total: ₹<?php echo number_format($row['total_amount'], 2); ?>
                </strong>
            </p>

            <span>
                Status: <?php echo htmlspecialchars($row['status']); ?>
            </span>

            <small>
                Ordered on: <?php echo htmlspecialchars($row['order_date']); ?>
            </small>

            <?php
            $order_id = (int) $row['id'];

            $item_stmt = $conn->prepare("
                SELECT
                    oi.id AS order_item_id,
                    oi.quantity,
                    oi.price,
                    m.item_name,
                    m.image
                FROM order_items oi
                JOIN menu m ON oi.menu_id = m.id
                WHERE oi.order_id = ?
            ");

            $item_stmt->bind_param("i", $order_id);
            $item_stmt->execute();

            $items = $item_stmt->get_result();

            if ($items->num_rows > 0):
            ?>

            <table class="order-items">

                <tr>
                    <th>Image</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>

                <?php while ($item = $items->fetch_assoc()): ?>

                <tr>

                    <td>
                        <img
                            src="../uploads/<?php echo htmlspecialchars($item['image']); ?>"
                            style="width:60px;height:50px;object-fit:cover;border-radius:6px;"
                            alt="Food item"
                        >
                    </td>

                    <td>
                        <?php echo htmlspecialchars($item['item_name']); ?>
                    </td>

                    <td>
                        <?php echo (int) $item['quantity']; ?>
                    </td>

                    <td>
                        ₹<?php echo number_format($item['price'], 2); ?>
                    </td>

                    <td>
                        ₹<?php echo number_format(
                            $item['quantity'] * $item['price'],
                            2
                        ); ?>
                    </td>

                    <td>

                        <?php if (
                            $row['status'] === 'Pending' &&
                            $row['order_status'] === 'Pending'
                        ): ?>

                        <form
                            method="POST"
                            action="orders.php"
                            onsubmit="return confirm('Remove this item?');"
                        >

                            <input
                                type="hidden"
                                name="delete_item"
                                value="<?php echo (int) $item['order_item_id']; ?>"
                            >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                            >

                            <button
                                type="submit"
                                class="delete-item-btn"
                            >❌</button>

                        </form>

                        <?php else: ?>

                            <span>Not editable</span>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </table>

            <?php endif; ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No orders placed yet.</p>

<?php endif; ?>

</section>
</div>

</body>
</html>
