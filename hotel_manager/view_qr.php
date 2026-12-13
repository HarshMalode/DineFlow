
<?php
session_start();
require_once "../db.php";

// Manager authentication
if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'manager' ||
    !isset($_SESSION['hotel_id'])
) {
    header("Location: manager_login.php");
    exit;
}

$hotel_id = (int)$_SESSION['hotel_id'];
$table_id = (int)($_GET['table_id'] ?? 0);

if ($table_id <= 0) {
    die("Invalid table selected.");
}

// Fetch only a table belonging to this manager's restaurant
$stmt = $conn->prepare("
    SELECT id, table_number
    FROM restaurant_tables
    WHERE id = ? AND hotel_id = ?
    LIMIT 1
");

$stmt->bind_param("ii", $table_id, $hotel_id);
$stmt->execute();

$result = $stmt->get_result();
$table = $result->fetch_assoc();
$stmt->close();

if (!$table) {
    die("Table not found or access denied.");
}

// Locate the QR image
$qr_file = "../assets/qr_codes/table_" . $table_id . ".png";
$qr_path = __DIR__ . "/" . $qr_file;

if (!file_exists($qr_path)) {
    die("QR image not found for this table.");
}

$table_number = htmlspecialchars($table['table_number']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Table QR Code | DineFlow</title>

<style>
body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #0b1120;
    color: #f8fafc;
    font-family: Arial, sans-serif;
}

.qr-card {
    width: 340px;
    max-width: calc(100% - 40px);
    padding: 30px;
    text-align: center;
    background: #111c30;
    border: 1px solid #24334a;
    border-radius: 15px;
}

h2 {
    margin-bottom: 8px;
}

p {
    color: #94a3b8;
}

.qr-image {
    width: 240px;
    max-width: 100%;
    margin: 20px auto;
    background: white;
    padding: 10px;
    border-radius: 8px;
}

button, .back-link {
    display: inline-block;
    margin: 6px 3px;
    padding: 11px 16px;
    border: none;
    border-radius: 7px;
    background: #38bdf8;
    color: #061321;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}

.back-link {
    background: #263449;
    color: white;
}

@media print {
    body {
        background: white;
        color: black;
    }

    .qr-card {
        border: none;
        background: white;
        color: black;
    }

    p {
        color: black;
    }

    .actions {
        display: none;
    }
}
</style>
</head>

<body>

<div class="qr-card">

    <h2>DineFlow</h2>

    <h3><?= $table_number; ?></h3>

    <p>Scan this QR code to access the restaurant menu.</p>

    <img
        src="<?= htmlspecialchars($qr_file); ?>"
        alt="QR code for <?= $table_number; ?>"
        class="qr-image"
    >

    <div class="actions">

        <a
            class="back-link"
            href="manage_tables.php"
        >Back</a>

        <a
            href="<?= htmlspecialchars($qr_file); ?>"
            download="DineFlow_Table_<?= (int)$table_id; ?>.png"
            class="back-link"
        >Download</a>

        <button onclick="window.print()">Print QR</button>

    </div>

</div>

</body>
</html>
