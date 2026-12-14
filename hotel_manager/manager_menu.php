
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

function menuRedirect() {
    header("Location: manager_menu.php");
    exit;
}

function setMenuMessage($message, $type = 'success') {
    $_SESSION['menu_message'] = $message;
    $_SESSION['menu_message_type'] = $type;
}

$message = $_SESSION['menu_message'] ?? '';
$message_type = $_SESSION['menu_message_type'] ?? 'success';

unset($_SESSION['menu_message'], $_SESSION['menu_message_type']);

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

/* Handle menu actions */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        setMenuMessage("Invalid request. Please try again.", "error");
        menuRedirect();
    }

    $action = $_POST['action'] ?? '';

    try {

        /* Add menu item */

        if ($action === 'add_item') {

            $item_name = trim($_POST['item_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $price = $_POST['price'] ?? '';
            $status = $_POST['status'] ?? '';

            if ($item_name === '' || $description === '' || $category === '') {
                throw new Exception("Please fill in all required fields.");
            }

            if (!is_numeric($price) || (float)$price <= 0) {
                throw new Exception("Please enter a valid price greater than zero.");
            }

            if (!in_array($status, ['Available', 'OutOfStock'], true)) {
                throw new Exception("Please select a valid availability status.");
            }

            if (strlen($item_name) > 150 || strlen($category) > 100) {
                throw new Exception("Item name or category is too long.");
            }

            /* Validate and upload image */

            $image_path = '';

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception("Image upload failed. Please try again.");
                }

                if ($_FILES['image']['size'] > 3 * 1024 * 1024) {
                    throw new Exception("Image size must not exceed 3 MB.");
                }

                $allowed_types = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['image']['tmp_name']);

                if (!isset($allowed_types[$mime])) {
                    throw new Exception("Only JPG, PNG and WEBP images are allowed.");
                }

                $upload_dir = dirname(__DIR__) . '/uploads/';

                if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
                    throw new Exception("Unable to create the upload directory.");
                }

                $file_name = bin2hex(random_bytes(16)) . '.' . $allowed_types[$mime];
                $destination = $upload_dir . $file_name;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    throw new Exception("Unable to save the uploaded image.");
                }

                $image_path = '../uploads/' . $file_name;
            }

            $stmt = $conn->prepare("
                INSERT INTO menu
                (hotel_id, item_name, description, price, category, image, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $price = (float)$price;

            $stmt->bind_param(
                "issdsss",
                $hotel_id,
                $item_name,
                $description,
                $price,
                $category,
                $image_path,
                $status
            );

            $stmt->execute();

            setMenuMessage("Menu item added successfully.");
        }

        /* Update availability */

        elseif ($action === 'update_status') {

            $item_id = (int)($_POST['item_id'] ?? 0);
            $status = $_POST['status'] ?? '';

            if ($item_id <= 0 ||
                !in_array($status, ['Available', 'OutOfStock'], true)) {
                throw new Exception("Invalid menu item or availability status.");
            }

            $stmt = $conn->prepare("
                UPDATE menu
                SET status = ?
                WHERE id = ? AND hotel_id = ?
            ");

            $stmt->bind_param("sii", $status, $item_id, $hotel_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                setMenuMessage("Item availability updated successfully.");
            } else {
                $check = $conn->prepare("
                    SELECT id FROM menu WHERE id = ? AND hotel_id = ?
                ");
                $check->bind_param("ii", $item_id, $hotel_id);
                $check->execute();

                if ($check->get_result()->num_rows > 0) {
                    setMenuMessage("Item availability is already up to date.");
                } else {
                    throw new Exception("Menu item not found.");
                }
            }
        }

        /* Delete menu item */

        elseif ($action === 'delete_item') {

            $item_id = (int)($_POST['item_id'] ?? 0);

            if ($item_id <= 0) {
                throw new Exception("Invalid menu item.");
            }

            $stmt = $conn->prepare("
                DELETE FROM menu
                WHERE id = ? AND hotel_id = ?
            ");

            $stmt->bind_param("ii", $item_id, $hotel_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                setMenuMessage("Menu item deleted successfully.");
            } else {
                throw new Exception("Menu item not found.");
            }
        }

        else {
            throw new Exception("Invalid action.");
        }

    } catch (mysqli_sql_exception $ex) {

        if ($ex->getCode() === 1451) {
            setMenuMessage(
                "This item is linked to existing orders and cannot be deleted. Set it to Out of Stock instead.",
                "error"
            );
        } else {
            setMenuMessage("A database error occurred. Please try again.", "error");
        }

    } catch (Exception $ex) {
        setMenuMessage($ex->getMessage(), "error");
    }

    menuRedirect();
}

/* Fetch menu items */

$stmt = $conn->prepare("
    SELECT *
    FROM menu
    WHERE hotel_id = ?
    ORDER BY id DESC
");

$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$result = $stmt->get_result();

$menu_items = [];
$total_items = 0;
$available_items = 0;
$out_of_stock = 0;
$categories = [];

while ($row = $result->fetch_assoc()) {

    $menu_items[] = $row;
    $total_items++;

    if ($row['status'] === 'Available') {
        $available_items++;
    } else {
        $out_of_stock++;
    }

    if (!in_array($row['category'], $categories, true)) {
        $categories[] = $row['category'];
    }
}

sort($categories);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Menu | <?= e($hotel['hotel_name']); ?></title>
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


/* Sidebar */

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

    background: #020617;
    border-right: 1px solid #1e293b;
    box-shadow: 2px 0 15px rgba(0, 0, 0, 0.25);

    overflow-y: auto;
    overflow-x: hidden;

    z-index: 1000;
}

.sidebar h2 {
    width: 100%;
    margin-bottom: 30px;

    text-align: center;
    color: #38bdf8;

    font-size: 20px;
    font-weight: 700;
    letter-spacing: 0.5px;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar ul {
    width: 100%;
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar ul li {
    width: 100%;
    margin-bottom: 8px;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;

    width: 100%;
    min-height: 46px;
    padding: 11px 12px;

    box-sizing: border-box;
    border-radius: 8px;

    color: #cbd5e1;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;

    white-space: nowrap;

    transition: background 0.25s, color 0.25s;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #1e293b;
    color: #38bdf8;
}

/* Sidebar icons */
.nav-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 23px;
    min-width: 23px;

    font-size: 18px;
    text-align: center;
}

/* Main Content */

.main-content {
    margin-left: 260px;

    width: calc(100% - 260px);
    min-height: 100vh;

    padding: 40px 25px;
    box-sizing: border-box;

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
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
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

/* Content panels */

.content-card {
    margin-top: 30px;
    padding: 25px;
    background: #020617;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.content-card h2 {
    color: #38bdf8;
    font-size: 1.2rem;
    margin-bottom: 8px;
}

.section-description {
    color: #94a3b8;
    font-size: 13px;
    margin-bottom: 22px;
    line-height: 1.7;
}

/* Form */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    color: #cbd5e1;
    font-size: 13px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 11px 13px;
    background: #0f172a;
    border: 1px solid #334155;
    color: #e5e7eb;
    border-radius: 8px;
    outline: none;
    font-size: 13px;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #38bdf8;
}

.form-group textarea {
    resize: vertical;
    min-height: 95px;
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #64748b;
}

.form-group input[type="file"] {
    padding: 9px;
}

.form-hint {
    color: #64748b;
    font-size: 11px;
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

.btn-secondary {
    background: #1e293b;
    color: #38bdf8;
    border: 1px solid #334155;
}

.btn-secondary:hover {
    background: #334155;
}

.btn-danger {
    background: #7f1d1d;
    color: #fecaca;
}

.btn-danger:hover {
    background: #991b1b;
}

.form-submit {
    grid-column: 1 / -1;
    display: flex;
    justify-content: flex-start;
    margin-top: 5px;
}

/* Alerts */

.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-top: 22px;
    font-size: 13px;
}

.alert.success {
    background: #064e3b;
    color: #a7f3d0;
}

.alert.error {
    background: #7f1d1d;
    color: #fecaca;
}

/* Menu toolbar */

.menu-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin: 20px 0;
}

.filters {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    flex: 1;
}

.filters input,
.filters select {
    padding: 10px 12px;
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 8px;
    color: #e5e7eb;
    font-size: 13px;
    outline: none;
}

.filters input {
    min-width: 200px;
    flex: 1;
}

.filters input:focus,
.filters select:focus {
    border-color: #38bdf8;
}

.item-count {
    color: #94a3b8;
    font-size: 12px;
    white-space: nowrap;
}

/* Menu table */

.table-wrapper {
    overflow-x: auto;
    border-radius: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}

th, td {
    padding: 15px 13px;
    text-align: left;
    vertical-align: middle;
    font-size: 13px;
}

th {
    background: #0f172a;
    color: #38bdf8;
    font-weight: 500;
    border-bottom: 1px solid #334155;
    white-space: nowrap;
}

td {
    border-bottom: 1px solid #1e293b;
    color: #cbd5e1;
}

tbody tr:hover {
    background: #1e293b;
}

.menu-image {
    width: 65px;
    height: 55px;
    object-fit: cover;
    border-radius: 8px;
    background: #1e293b;
}

.image-placeholder {
    width: 65px;
    height: 55px;
    background: #1e293b;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.item-name {
    color: #e5e7eb;
    font-weight: 500;
}

.price {
    color: #38bdf8;
    font-weight: 600;
    white-space: nowrap;
}

/* Availability */

.status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
}

.status.Available {
    background: #064e3b;
    color: #6ee7b7;
}

.status.OutOfStock {
    background: #7f1d1d;
    color: #fecaca;
}

.status-form {
    display: flex;
    align-items: center;
    gap: 6px;
}

.status-form select {
    padding: 7px;
    background: #0f172a;
    color: #e5e7eb;
    border: 1px solid #334155;
    border-radius: 7px;
    font-size: 11px;
}

.status-form button {
    padding: 7px 10px;
    font-size: 11px;
}

/* Empty state */

.empty-state {
    text-align: center;
    padding: 35px 15px;
    color: #94a3b8;
}

.empty-state h3 {
    color: #38bdf8;
    margin-bottom: 8px;
    font-size: 17px;
}

.empty-state p {
    font-size: 13px;
}

/* Responsive */
@media(max-width: 768px) {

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
        padding: 10px 8px;
        gap: 8px;
    }

    .nav-icon {
        width: 20px;
        min-width: 20px;
        font-size: 16px;
    }

    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 25px 18px;
    }

    header h1 {
        font-size: 1.6rem;
    }
}

@media(max-width: 520px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full-width,
    .form-submit {
        grid-column: 1;
    }

    .content-card {
        padding: 18px;
    }

    .menu-toolbar {
        align-items: stretch;
    }

    .filters {
        flex-direction: column;
    }

    .filters input,
    .filters select {
        width: 100%;
        min-width: 0;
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
        <li><a href="view_order.php">📦 View Orders</a></li>
        <li><a href="manager_menu.php" class="active">🍽 Manage Menu</a></li>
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
        <h1>🍽 Menu Management</h1>
        <p>Add menu items, manage availability and maintain your restaurant menu.</p>
    </header>

    <?php if ($message !== ''): ?>
        <div class="alert <?= e($message_type); ?>">
            <?= e($message); ?>
        </div>
    <?php endif; ?>

    <!-- Menu Summary -->

    <section class="cards">

        <div class="card">
            <h3>Total Menu Items</h3>
            <p><?= $total_items; ?></p>
            <span>Items in your restaurant menu</span>
        </div>

        <div class="card">
            <h3>Available Items</h3>
            <p><?= $available_items; ?></p>
            <span>Currently available to customers</span>
        </div>

        <div class="card">
            <h3>Out of Stock</h3>
            <p><?= $out_of_stock; ?></p>
            <span>Currently unavailable items</span>
        </div>

        <div class="card">
            <h3>Categories</h3>
            <p><?= count($categories); ?></p>
            <span>Menu categories created</span>
        </div>

    </section>

    <!-- Add Menu Item -->

    <section class="content-card">

        <h2>➕ Add New Menu Item</h2>

        <p class="section-description">
            Enter the dish details below to add a new item to your restaurant menu.
        </p>

        <form method="POST" enctype="multipart/form-data" class="form-grid">

            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action" value="add_item">

            <div class="form-group">
                <label>Item Name *</label>
                <input
                    type="text"
                    name="item_name"
                    placeholder="Example: Paneer Butter Masala"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label>Price (₹) *</label>
                <input
                    type="number"
                    name="price"
                    placeholder="Enter item price"
                    min="0.01"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-group">
                <label>Category *</label>
                <input
                    type="text"
                    name="category"
                    placeholder="Example: Veg, Non-Veg, Drinks"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label>Availability *</label>
                <select name="status" required>
                    <option value="Available">Available</option>
                    <option value="OutOfStock">Out of Stock</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label>Description *</label>
                <textarea
                    name="description"
                    placeholder="Describe the dish and its ingredients..."
                    required
                ></textarea>
            </div>

            <div class="form-group full-width">
                <label>Item Image</label>
                <input
                    type="file"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                <span class="form-hint">Optional. JPG, PNG or WEBP. Maximum size: 3 MB.</span>
            </div>

            <div class="form-submit">
                <button type="submit" class="btn">
                    Add Menu Item
                </button>
            </div>

        </form>

    </section>

    <!-- Menu Items -->

    <section class="content-card">

        <h2>📋 Restaurant Menu</h2>

        <p class="section-description">
            View your menu items and update their availability whenever required.
        </p>

        <div class="menu-toolbar">

            <div class="filters">

                <input
                    type="search"
                    id="searchInput"
                    placeholder="Search menu items..."
                >

                <select id="categoryFilter">
                    <option value="">All Categories</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e(strtolower($category)); ?>">
                            <?= e($category); ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <select id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="Available">Available</option>
                    <option value="OutOfStock">Out of Stock</option>
                </select>

            </div>

            <span class="item-count">
                <?= $total_items; ?> items
            </span>

        </div>

        <?php if (!empty($menu_items)): ?>

            <div class="table-wrapper">

                <table id="menuTable">

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Availability</th>
                            <th>Update Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($menu_items as $row): ?>

                            <?php
                            $item_id = (int)$row['id'];
                            $item_status = $row['status'] === 'Available'
                                ? 'Available'
                                : 'OutOfStock';
                            ?>

                            <tr
                                data-name="<?= e(strtolower($row['item_name'])); ?>"
                                data-category="<?= e(strtolower($row['category'])); ?>"
                                data-status="<?= e($item_status); ?>"
                            >

                                <td>
                                    <?php if (!empty($row['image'])): ?>
                                        <img
                                            class="menu-image"
                                            src="<?= e($row['image']); ?>"
                                            alt="<?= e($row['item_name']); ?>"
                                            loading="lazy"
                                            onerror="this.style.display='none';"
                                        >
                                    <?php else: ?>
                                        <div class="image-placeholder">🍽️</div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="item-name">
                                        <?= e($row['item_name']); ?>
                                    </span>
                                </td>

                                <td><?= e($row['category']); ?></td>

                                <td class="price">
                                    ₹<?= number_format((float)$row['price'], 2); ?>
                                </td>

                                <td>
                                    <span class="status <?= e($item_status); ?>">
                                        <?= $item_status === 'Available'
                                            ? 'Available'
                                            : 'Out of Stock'; ?>
                                    </span>
                                </td>

                                <td>

                                    <form method="POST" class="status-form">

                                        <input type="hidden" name="csrf_token"
                                               value="<?= e($_SESSION['csrf_token']); ?>">

                                        <input type="hidden" name="action"
                                               value="update_status">

                                        <input type="hidden" name="item_id"
                                               value="<?= $item_id; ?>">

                                        <select name="status" aria-label="Item availability">
                                            <option value="Available"
                                                <?= $item_status === 'Available' ? 'selected' : ''; ?>>
                                                Available
                                            </option>

                                            <option value="OutOfStock"
                                                <?= $item_status === 'OutOfStock' ? 'selected' : ''; ?>>
                                                Out of Stock
                                            </option>
                                        </select>

                                        <button type="submit" class="btn">
                                            Save
                                        </button>

                                    </form>

                                </td>

                                <td>

                                    <form method="POST"
                                          onsubmit="return confirm('Delete <?= e($row['item_name']); ?> from the menu?');">

                                        <input type="hidden" name="csrf_token"
                                               value="<?= e($_SESSION['csrf_token']); ?>">

                                        <input type="hidden" name="action"
                                               value="delete_item">

                                        <input type="hidden" name="item_id"
                                               value="<?= $item_id; ?>">

                                        <button type="submit" class="btn btn-danger">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="empty-state" id="noResults" style="display:none;">
                <h3>No Matching Items</h3>
                <p>Try changing your search or filter.</p>
            </div>

        <?php else: ?>

            <div class="empty-state">
                <h3>Your Menu Is Empty</h3>
                <p>Add your first menu item using the form above.</p>
            </div>

        <?php endif; ?>

    </section>

</div>

<script>
const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const statusFilter = document.getElementById('statusFilter');
const menuRows = document.querySelectorAll('#menuTable tbody tr');
const noResults = document.getElementById('noResults');

function filterMenu() {
    const search = searchInput.value.trim().toLowerCase();
    const category = categoryFilter.value.toLowerCase();
    const status = statusFilter.value;

    let visibleCount = 0;

    menuRows.forEach(function(row) {
        const name = row.dataset.name;
        const rowCategory = row.dataset.category;
        const rowStatus = row.dataset.status;

        const matchesSearch = name.includes(search);
        const matchesCategory = !category || rowCategory === category;
        const matchesStatus = !status || rowStatus === status;

        const visible = matchesSearch && matchesCategory && matchesStatus;

        row.style.display = visible ? '' : 'none';

        if (visible) {
            visibleCount++;
        }
    });

    if (noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

if (searchInput) searchInput.addEventListener('input', filterMenu);
if (categoryFilter) categoryFilter.addEventListener('change', filterMenu);
if (statusFilter) statusFilter.addEventListener('change', filterMenu);
</script>

</body>
</html>
