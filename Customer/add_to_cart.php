
<?php
session_start();
require_once '../db.php';

// 1. Verify customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: /DineFlow/login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// 2. Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: orders.php");
    exit;
}

// 3. Validate submitted values
$menu_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$hotel_id = filter_input(INPUT_POST, 'hotel_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

if (!$menu_id || !$hotel_id || !$quantity || $quantity < 1 || $quantity > 50) {
    exit("Invalid order details. Please try again.");
}

try {
    // 4. Verify dish belongs to this hotel and get trusted price
    $menu_stmt = $conn->prepare("
        SELECT id, item_name, price
        FROM menu
        WHERE id = ? AND hotel_id = ? AND status = 'Available'
        LIMIT 1
    ");

    $menu_stmt->bind_param("ii", $menu_id, $hotel_id);
    $menu_stmt->execute();

    $menu_result = $menu_stmt->get_result();

    if ($menu_result->num_rows !== 1) {
        exit("This dish is unavailable. Please refresh the menu.");
    }

    $menu = $menu_result->fetch_assoc();

    // Never trust price or name sent by the browser
    $price = (float) $menu['price'];
    $name = $menu['item_name'];

    $item_total = $price * $quantity;

    // 5. Start database transaction
$conn->begin_transaction();


// 6. Identify the selected table session (QR or manual selection)
$table_session_id = null;

if (
    isset($_SESSION['qr_table_id'], $_SESSION['qr_hotel_id']) &&
    (int) $_SESSION['qr_hotel_id'] === $hotel_id
) {
    $table_id = (int) $_SESSION['qr_table_id'];

    // Lock and verify the selected table
    $table_check = $conn->prepare("
        SELECT id, occupancy_status
        FROM restaurant_tables
        WHERE id = ?
          AND hotel_id = ?
          AND status = 'Active'
        LIMIT 1
        FOR UPDATE
    ");

    $table_check->bind_param("ii", $table_id, $hotel_id);
    $table_check->execute();

    $table = $table_check->get_result()->fetch_assoc();
    $table_check->close();

    if (!$table) {
        throw new Exception("The selected restaurant table is unavailable.");
    }

    if ($table['occupancy_status'] === 'Reserved') {
        throw new Exception("This table is reserved.");
    }

    // Check whether this table already has an open session
    $session_stmt = $conn->prepare("
        SELECT id
        FROM table_sessions
        WHERE hotel_id = ?
          AND table_id = ?
          AND session_status = 'Open'
        ORDER BY id DESC
        LIMIT 1
        FOR UPDATE
    ");

    $session_stmt->bind_param("ii", $hotel_id, $table_id);
    $session_stmt->execute();

    $session = $session_stmt->get_result()->fetch_assoc();
    $session_stmt->close();

    if ($session) {

        // Reuse the existing session
        $table_session_id = (int) $session['id'];

    } else {

        // Do not silently create a new session for a stale occupied table
        if ($table['occupancy_status'] === 'Occupied') {
            throw new Exception("This table requires manager attention.");
        }

        // Create a new session
        $create_session = $conn->prepare("
            INSERT INTO table_sessions
                (hotel_id, table_id, session_status, opened_at)
            VALUES (?, ?, 'Open', NOW())
        ");

        $create_session->bind_param("ii", $hotel_id, $table_id);
        $create_session->execute();

        $table_session_id = (int) $conn->insert_id;
        $create_session->close();
    }

    // Ensure the table is marked occupied and update activity
    $update_table = $conn->prepare("
        UPDATE restaurant_tables
        SET occupancy_status = 'Occupied',
            last_activity = NOW()
        WHERE id = ? AND hotel_id = ?
    ");

    $update_table->bind_param("ii", $table_id, $hotel_id);
    $update_table->execute();
    $update_table->close();
}

    // Find existing pending order
    $check_stmt = $conn->prepare("
    SELECT id, total_amount
    FROM orders
    WHERE user_id = ?
      AND hotel_id = ?
      AND status = 'Pending'
      AND table_session_id <=> ?
    ORDER BY id DESC
    LIMIT 1
    FOR UPDATE
    ");

    $check_stmt->bind_param("iii", $user_id, $hotel_id, $table_session_id);
    $check_stmt->execute();

    $order_result = $check_stmt->get_result();

    if ($order_result->num_rows > 0) {

        // 6. Update existing pending order
        $order = $order_result->fetch_assoc();

        $order_id = (int) $order['id'];
        $new_total = (float) $order['total_amount'] + $item_total;

        $update_stmt = $conn->prepare("
            UPDATE orders
            SET total_amount = ?
            WHERE id = ? AND user_id = ?
        ");

        $update_stmt->bind_param(
            "dii",
            $new_total,
            $order_id,
            $user_id
        );

        $update_stmt->execute();

    } else {

        // 7. Create a new pending order
        $insert_stmt = $conn->prepare("
    INSERT INTO orders
        (user_id, hotel_id, table_session_id, total_amount, status, order_date)
    VALUES (?, ?, ?, ?, 'Pending', NOW())
    ");

    $insert_stmt->bind_param(
        "iiid",
        $user_id,
        $hotel_id,
        $table_session_id,
        $item_total
    );

    $insert_stmt->execute();

    $order_id = $conn->insert_id;
    }

    // 8. Insert the order item
    $item_stmt = $conn->prepare("
        INSERT INTO order_items
            (order_id, menu_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");

    $item_stmt->bind_param(
        "iiid",
        $order_id,
        $menu_id,
        $quantity,
        $price
    );

    $item_stmt->execute();

    // 9. Commit all database changes
    $conn->commit();

    // 10. Update session cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;

    foreach ($_SESSION['cart'] as &$cart_item) {
        if (
            (int) $cart_item['id'] === $menu_id &&
            (int) $cart_item['hotel_id'] === $hotel_id
        ) {
            $cart_item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    unset($cart_item);

    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $menu_id,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'hotel_id' => $hotel_id
        ];
    }

    // 11. Redirect to orders page
    header("Location: orders.php?added=1");
    exit;

} catch (Throwable $e) {

    // Roll back incomplete database operations
    try {
        $conn->rollback();
    } catch (Throwable $rollback_error) {
        // Preserve original error handling
    }

    error_log("DineFlow order creation error: " . $e->getMessage());

    exit("Unable to place your order. Please try again.");
}
