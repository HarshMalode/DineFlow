
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /DineFlow/login.php");
    exit();
}

include '../db.php';

$hotel_id = isset($_GET['hotel_id'])
    ? intval($_GET['hotel_id'])
    : (isset($_POST['hotel_id']) ? intval($_POST['hotel_id']) : 0);

if ($hotel_id <= 0) {
    header("Location: hotels.php");
    exit();
}

// Verify hotel
$stmt = $conn->prepare(
    "SELECT hotel_name FROM hotels WHERE id = ? AND status = 'active'"
);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$hotel = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$hotel) {
    header("Location: hotels.php");
    exit();
}

$error = "";

// Handle table selection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $table_id = intval($_POST['table_id'] ?? 0);

    if ($table_id <= 0) {
        $error = "Please select a valid table.";
    } else {
        try {
            $conn->begin_transaction();

            // Lock the selected table to prevent simultaneous selection
            $stmt = $conn->prepare("
                SELECT id, table_number
                FROM restaurant_tables
                WHERE id = ?
                  AND hotel_id = ?
                  AND status = 'Active'
                  AND occupancy_status = 'Available'
                FOR UPDATE
            ");

            $stmt->bind_param("ii", $table_id, $hotel_id);
            $stmt->execute();
            $selected_table = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$selected_table) {
                throw new Exception(
                    "This table is no longer available. Please choose another table."
                );
            }

            // Mark table as occupied
            $stmt = $conn->prepare("
                UPDATE restaurant_tables
                SET occupancy_status = 'Occupied',
                    last_activity = NOW()
                WHERE id = ?
                  AND hotel_id = ?
                  AND occupancy_status = 'Available'
            ");

            $stmt->bind_param("ii", $table_id, $hotel_id);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                $stmt->close();
                throw new Exception("Unable to select this table. Please try again.");
            }

            $stmt->close();

            // Create an open table session
            $stmt = $conn->prepare("
                INSERT INTO table_sessions
                    (hotel_id, table_id, session_status, opened_at)
                VALUES (?, ?, 'Open', NOW())
            ");

            $stmt->bind_param("ii", $hotel_id, $table_id);
            $stmt->execute();

            $table_session_id = $conn->insert_id;
            $stmt->close();

            $conn->commit();

            // Save selected table in customer session
            $_SESSION['qr_table_id'] = $table_id;
            $_SESSION['qr_hotel_id'] = $hotel_id;
            $_SESSION['qr_table_number'] = $selected_table['table_number'];

            header("Location: menu.php?hotel_id=" . $hotel_id);
            exit();

        } catch (Throwable $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}

// Fetch tables
$stmt = $conn->prepare("
    SELECT id, table_number, seating_capacity, occupancy_status
    FROM restaurant_tables
    WHERE hotel_id = ?
      AND status = 'Active'
    ORDER BY table_number ASC
");

$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$tables = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DineFlow | Select Table</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="../assets/css/customer.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
.table-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.table-card {
    background: #020617;
    color: #e5e7eb;
    border: 1px solid #1e293b;
    border-radius: 15px;
    padding: 22px;
    text-align: center;
}

.table-card h3 {
    margin-bottom: 8px;
}

.table-card p {
    color: #94a3b8;
    font-size: 14px;
}

.table-card.available {
    border-color: #22c55e;
}

.table-card.occupied {
    border-color: #ef4444;
    opacity: 0.65;
}

.table-card.reserved {
    border-color: #f59e0b;
    opacity: 0.65;
}

.select-table-btn {
    width: 100%;
    margin-top: 15px;
    padding: 10px;
    border: none;
    border-radius: 25px;
    background: #38bdf8;
    color: #020617;
    font-family: inherit;
    font-weight: 600;
    cursor: pointer;
}

.select-table-btn:hover {
    background: #0ea5e9;
    color: white;
}

.select-table-btn:disabled {
    background: #475569;
    color: #cbd5e1;
    cursor: not-allowed;
}

.error-message {
    background: #7f1d1d;
    color: #fecaca;
    padding: 12px;
    border-radius: 8px;
    margin-top: 20px;
}

@media(max-width: 480px) {
    .table-container {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>DineFlow</h2>
    <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a class="active" href="hotels.php">🏨 Hotels</a></li>
        <li><a href="menu.php">🍽 View Menu</a></li>
        <li><a href="orders.php">📦 My Orders</a></li>
        <li><a href="profile.php">👤 Profile</a></li>
        <li><a href="/DineFlow/logout.php">🔒 Logout</a></li>
    </ul>
</div>

<div class="main-content">

<header>
    <h1>Select Your Table</h1>
    <p><?php echo htmlspecialchars($hotel['hotel_name']); ?></p>
    <p>Choose an available table to continue to the menu.</p>
</header>

<?php if ($error !== ''): ?>
    <div class="error-message">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<section class="table-container">

<?php if ($tables->num_rows > 0): ?>

    <?php while ($table = $tables->fetch_assoc()): ?>

        <?php
        $status = $table['occupancy_status'];
        $is_available = ($status === 'Available');
        ?>

        <div class="table-card <?php echo strtolower($status); ?>">

            <h3>
                Table <?php echo htmlspecialchars($table['table_number']); ?>
            </h3>

            <p>
                Seating Capacity:
                <?php echo (int)$table['seating_capacity']; ?> people
            </p>

            <p>
                Status: <?php echo htmlspecialchars($status); ?>
            </p>

            <form method="POST">
                <input type="hidden" name="hotel_id"
                       value="<?php echo $hotel_id; ?>">

                <input type="hidden" name="table_id"
                       value="<?php echo (int)$table['id']; ?>">

                <button type="submit"
                        class="select-table-btn"
                        <?php echo !$is_available ? 'disabled' : ''; ?>>

                    <?php echo $is_available ? 'Select Table' : $status; ?>

                </button>
            </form>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No active tables are available at this hotel.</p>

<?php endif; ?>

</section>
</div>

</body>
</html>
