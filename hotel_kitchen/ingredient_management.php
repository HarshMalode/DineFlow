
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

/* CSRF Protection */

if (empty($_SESSION['kitchen_csrf'])) {
    $_SESSION['kitchen_csrf'] = bin2hex(random_bytes(32));
}

$message = '';
$error = '';

/* Handle Add, Edit and Delete */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['kitchen_csrf'], $token)
    ) {
        $error = "Invalid request. Please refresh the page.";

    } else {

        $action = $_POST['action'] ?? '';

        if ($action === 'save') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $name = trim($_POST['ingredient_name'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_FLOAT);
            $unit = trim($_POST['unit'] ?? '');
            $minimum_stock = filter_input(INPUT_POST, 'minimum_stock', FILTER_VALIDATE_FLOAT);

            if (
                $name === '' ||
                $category === '' ||
                $unit === '' ||
                $quantity === false || $quantity === null || $quantity < 0 ||
                $minimum_stock === false || $minimum_stock === null || $minimum_stock < 0
            ) {
                $error = "Please enter valid ingredient details.";

            } elseif ($id) {

                $stmt = $conn->prepare("
                    UPDATE ingredient_inventory
                    SET ingredient_name = ?,
                        category = ?,
                        quantity = ?,
                        unit = ?,
                        minimum_stock = ?
                    WHERE id = ? AND hotel_id = ?
                ");

                $stmt->bind_param(
                    "ssdsdii",
                    $name,
                    $category,
                    $quantity,
                    $unit,
                    $minimum_stock,
                    $id,
                    $hotel_id
                );

                if ($stmt->execute() && $stmt->affected_rows >= 0) {
                    $message = "Ingredient updated successfully.";
                } else {
                    $error = "Unable to update ingredient.";
                }

                $stmt->close();

            } else {

                $stmt = $conn->prepare("
                    INSERT INTO ingredient_inventory
                    (hotel_id, ingredient_name, category, quantity, unit, minimum_stock)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "issdsd",
                    $hotel_id,
                    $name,
                    $category,
                    $quantity,
                    $unit,
                    $minimum_stock
                );

                if ($stmt->execute()) {
                    $message = "Ingredient added successfully.";
                } else {
                    $error = "Unable to add ingredient.";
                }

                $stmt->close();
            }

        } elseif ($action === 'delete') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if (!$id) {
                $error = "Invalid ingredient.";

            } else {

                $stmt = $conn->prepare("
                    DELETE FROM ingredient_inventory
                    WHERE id = ? AND hotel_id = ?
                ");

                $stmt->bind_param("ii", $id, $hotel_id);

                if ($stmt->execute() && $stmt->affected_rows > 0) {
                    $message = "Ingredient deleted successfully.";
                } else {
                    $error = "Ingredient not found or could not be deleted.";
                }

                $stmt->close();
            }
        }
    }
}

/* Fetch Hotel Information */

$stmt = $conn->prepare("SELECT hotel_name FROM hotels WHERE id = ?");
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$hotel = $stmt->get_result()->fetch_assoc();
$hotel_name = $hotel['hotel_name'] ?? 'DineFlow';
$stmt->close();

/* Fetch Inventory */

$stmt = $conn->prepare("
    SELECT *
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

/* Fetch Ingredient for Editing */

$edit_ingredient = null;

if (isset($_GET['edit'])) {

    $edit_id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($edit_id) {

        $edit_stmt = $conn->prepare("
            SELECT *
            FROM ingredient_inventory
            WHERE id = ? AND hotel_id = ?
        ");

        $edit_stmt->bind_param("ii", $edit_id, $hotel_id);
        $edit_stmt->execute();

        $edit_ingredient = $edit_stmt->get_result()->fetch_assoc();

        $edit_stmt->close();
    }
}

/* Summary */

$total_ingredients = count($ingredients);
$low_stock = 0;
$out_of_stock = 0;

foreach ($ingredients as $ingredient) {

    if ((float)$ingredient['quantity'] <= 0) {
        $out_of_stock++;
    } elseif (
        (float)$ingredient['quantity'] <=
        (float)$ingredient['minimum_stock']
    ) {
        $low_stock++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ingredient Management | DineFlow</title>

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

/* SIDEBAR */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 245px;
    height: 100vh;
    background: #020617;
    padding: 28px 18px;
    border-right: 1px solid #1e293b;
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

.sidebar a,
.sidebar a:link,
.sidebar a:visited {
    display: block;
    text-decoration: none;
    color: #cbd5e1;
    padding: 13px 15px;
    border-radius: 9px;
    margin-bottom: 8px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #0c2538;
    color: #38bdf8;
}

/* MAIN */

.main {
    margin-left: 245px;
    width: calc(100% - 245px);
    min-height: 100vh;
    padding: 30px;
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
    font-size: 13px;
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

/* SUMMARY */

.summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
    margin-bottom: 28px;
}

.summary-card {
    background: #111c30;
    border: 1px solid #26354b;
    border-radius: 13px;
    padding: 20px;
}

.summary-card p {
    color: #94a3b8;
    font-size: 13px;
    margin-bottom: 12px;
}

.summary-card h2 {
    font-size: 28px;
}

.summary-card.total {
    border-left: 4px solid #a78bfa;
}

.summary-card.low {
    border-left: 4px solid #facc15;
}

.summary-card.out {
    border-left: 4px solid #ef4444;
}

/* FORM */

.panel {
    background: #111c30;
    border: 1px solid #26354b;
    border-radius: 13px;
    padding: 22px;
    margin-bottom: 25px;
}

.panel h2 {
    font-size: 19px;
    margin-bottom: 20px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.form-group label {
    display: block;
    color: #cbd5e1;
    font-size: 13px;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 11px;
    background: #020617;
    border: 1px solid #334155;
    border-radius: 8px;
    color: #e2e8f0;
    outline: none;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #38bdf8;
}

.primary-btn {
    margin-top: 18px;
    padding: 11px 20px;
    background: #38bdf8;
    color: #020617;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
}

/* INVENTORY TABLE */

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid #26354b;
    font-size: 13px;
}

th {
    color: #94a3b8;
    font-weight: 600;
}

td {
    color: #e2e8f0;
}

.stock-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.stock-good {
    background: #052e24;
    color: #86efac;
}

.stock-low {
    background: #422f08;
    color: #facc15;
}

.stock-out {
    background: #450a0a;
    color: #fca5a5;
}

/* ACTION BUTTONS */

.action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.edit-btn,
.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 65px;
    padding: 8px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    white-space: nowrap;
}

.edit-btn {
    background: #082f49;
    color: #7dd3fc;
    border-color: #075985;
}

.edit-btn:hover {
    background: #075985;
    color: #ffffff;
}

.delete-btn {
    background: #450a0a;
    color: #fca5a5;
    border-color: #991b1b;
}

.delete-btn:hover {
    background: #991b1b;
    color: #ffffff;
}

.cancel-btn {
    display: inline-block;
    margin: 18px 0 0 10px;
    padding: 11px 18px;
    background: #334155;
    color: #e2e8f0;
    border-radius: 8px;
    text-decoration: none;
}

.action-btn {
    padding: 7px 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    margin: 2px;
}

.delete-btn {
    background: #450a0a;
    color: #fca5a5;
}

.empty-state {
    text-align: center;
    padding: 30px;
    color: #94a3b8;
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .sidebar {
        width: 190px;
    }

    .main {
        margin-left: 190px;
        width: calc(100% - 190px);
        padding: 22px;
    }

    .form-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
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
        flex-direction: column;
        align-items: flex-start;
    }

    .form-grid {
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

    <a href="ingredient_management.php" class="active">
        ◈ &nbsp; Ingredient Management
    </a>

    <a href="inventory_analytics.php">▥ &nbsp; Inventory Analytics</a>
    <div class="nav-label">Account</div>

    <a href="../logout.php">↪ &nbsp; Logout</a>

</aside>

<main class="main">

    <header class="topbar">

        <div class="page-title">
            <h1>Ingredient Management</h1>
            <p>Monitor and manage your restaurant ingredient inventory.</p>
        </div>

        <div class="profile">
            Kitchen Supervisor: <strong><?= e($supervisor_name) ?></strong>
        </div>

    </header>

    <?php if ($message): ?>
        <div class="alert success"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert danger"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- SUMMARY -->

    <section class="summary">

        <div class="summary-card total">
            <p>Total Ingredients</p>
            <h2><?= $total_ingredients ?></h2>
        </div>

        <div class="summary-card low">
            <p>Low Stock</p>
            <h2><?= $low_stock ?></h2>
        </div>

        <div class="summary-card out">
            <p>Out of Stock</p>
            <h2><?= $out_of_stock ?></h2>
        </div>

    </section>

    <!-- ADD INGREDIENT -->

    <section class="panel">

        <h2>
            <?= $edit_ingredient ? 'Edit Ingredient' : 'Add New Ingredient' ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= e($_SESSION['kitchen_csrf']) ?>">
            
            <input type="hidden" name="id"
                value="<?= (int)($edit_ingredient['id'] ?? 0) ?>">

            <input type="hidden" name="action" value="save">

            <div class="form-grid">

            <div class="form-group">
                <label>Ingredient Name</label>
                <input type="text" name="ingredient_name"
                    maxlength="150" required
                    value="<?= e($edit_ingredient['ingredient_name'] ?? '') ?>"
                    placeholder="Example: Rice">
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <?php
                    $categories = ['Grains', 'Vegetables', 'Dairy', 'Spices', 'Oils', 'Meat', 'Other'];
                    foreach ($categories as $category):
                    ?>
                        <option value="<?= e($category) ?>"
                            <?= (($edit_ingredient['category'] ?? '') === $category) ? 'selected' : '' ?>>
                            <?= e($category) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Available Quantity</label>
                <input type="number" name="quantity"
                    min="0" step="0.01" required
                    value="<?= e($edit_ingredient['quantity'] ?? '') ?>"
                    placeholder="Example: 25">
            </div>

            <div class="form-group">
                <label>Unit</label>
                <select name="unit" required>
                    <option value="">Select Unit</option>
                    <?php
                    $units = [
                        'kg' => 'Kilogram (kg)',
                        'g' => 'Gram (g)',
                        'litre' => 'Litre',
                        'ml' => 'Millilitre (ml)',
                        'pieces' => 'Pieces',
                        'packets' => 'Packets'
                    ];
                    foreach ($units as $value => $label):
                    ?>
                        <option value="<?= e($value) ?>"
                            <?= (($edit_ingredient['unit'] ?? '') === $value) ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Minimum Stock Level</label>
                <input type="number" name="minimum_stock"
                    min="0" step="0.01" required
                    value="<?= e($edit_ingredient['minimum_stock'] ?? '') ?>"
                    placeholder="Example: 5">
            </div>

        </div>

           <button type="submit" class="primary-btn">
                <?= $edit_ingredient ? 'Save Changes' : '+ Add Ingredient' ?>
            </button>

            <?php if ($edit_ingredient): ?>
                <a href="ingredient_management.php" class="cancel-btn">
                    Cancel
                </a>
            <?php endif; ?>

        </form>

    </section>

    <!-- INVENTORY LIST -->

    <section class="panel">

        <h2>Ingredient Inventory</h2>

        <?php if (!empty($ingredients)): ?>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Ingredient</th>
                        <th>Category</th>
                        <th>Available Stock</th>
                        <th>Minimum Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($ingredients as $ingredient): ?>

                    <?php
                    $quantity = (float)$ingredient['quantity'];
                    $minimum = (float)$ingredient['minimum_stock'];

                    if ($quantity <= 0) {
                        $stock_class = 'stock-out';
                        $stock_status = 'Out of Stock';
                    } elseif ($quantity <= $minimum) {
                        $stock_class = 'stock-low';
                        $stock_status = 'Low Stock';
                    } else {
                        $stock_class = 'stock-good';
                        $stock_status = 'Available';
                    }
                    ?>

                    <tr>

                        <td><?= e($ingredient['ingredient_name']) ?></td>

                        <td><?= e($ingredient['category']) ?></td>

                        <td>
                            <?= e($ingredient['quantity']) ?>
                            <?= e($ingredient['unit']) ?>
                        </td>

                        <td>
                            <?= e($ingredient['minimum_stock']) ?>
                            <?= e($ingredient['unit']) ?>
                        </td>

                        <td>
                            <span class="stock-badge <?= $stock_class ?>">
                                <?= e($stock_status) ?>
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a href="ingredient_management.php?edit=<?= (int)$ingredient['id'] ?>"
                                class="edit-btn">
                                    Edit
                                </a>

                                <form method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this ingredient?');">

                                    <input type="hidden" name="csrf_token"
                                        value="<?= e($_SESSION['kitchen_csrf']) ?>">

                                    <input type="hidden" name="action" value="delete">

                                    <input type="hidden" name="id"
                                        value="<?= (int)$ingredient['id'] ?>">

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php else: ?>

            <div class="empty-state">
                No ingredients added yet. Add your first ingredient above.
            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
