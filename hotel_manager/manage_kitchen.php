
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

$hotel_id = (int) $_SESSION['hotel_id'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$message_type = 'success';

if (isset($_SESSION['kitchen_message'])) {
    $message = $_SESSION['kitchen_message'];
    $message_type = $_SESSION['kitchen_message_type'] ?? 'success';
    unset($_SESSION['kitchen_message'], $_SESSION['kitchen_message_type']);
}

function redirectKitchen() {
    header("Location: manage_kitchen.php");
    exit;
}

function setKitchenMessage($message, $type = 'success') {
    $_SESSION['kitchen_message'] = $message;
    $_SESSION['kitchen_message_type'] = $type;
}

$hotelStmt = $conn->prepare("SELECT hotel_name FROM hotels WHERE id = ?");
$hotelStmt->bind_param("i", $hotel_id);
$hotelStmt->execute();
$hotel = $hotelStmt->get_result()->fetch_assoc();

if (!$hotel) {
    die("Hotel not found!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        setKitchenMessage("Invalid request. Please try again.", "error");
        redirectKitchen();
    }

    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'register') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Please enter a valid name and email address.");
            }

            if (strlen($password) < 8) {
                throw new Exception("Password must contain at least 8 characters.");
            }

            $check = $conn->prepare(
                "SELECT id FROM kitchen_supervisors WHERE hotel_id = ? OR email = ?"
            );
            $check->bind_param("is", $hotel_id, $email);
            $check->execute();

            if ($check->get_result()->num_rows > 0) {
                throw new Exception("A Kitchen Supervisor already exists for this hotel, or this email is already registered.");
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO kitchen_supervisors (hotel_id, name, email, password)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("isss", $hotel_id, $name, $email, $hashedPassword);
            $stmt->execute();

            setKitchenMessage("Kitchen Supervisor registered successfully.");
        }

        elseif ($action === 'update_profile') {
            $supervisor_id = (int)($_POST['supervisor_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if ($supervisor_id <= 0 || $name === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Please enter valid supervisor details.");
            }

            $check = $conn->prepare(
                "SELECT id FROM kitchen_supervisors
                 WHERE email = ? AND id != ?"
            );
            $check->bind_param("si", $email, $supervisor_id);
            $check->execute();

            if ($check->get_result()->num_rows > 0) {
                throw new Exception("This email address is already in use.");
            }

            $stmt = $conn->prepare(
                "UPDATE kitchen_supervisors
                 SET name = ?, email = ?
                 WHERE id = ? AND hotel_id = ?"
            );
            $stmt->bind_param("ssii", $name, $email, $supervisor_id, $hotel_id);
            $stmt->execute();

            setKitchenMessage("Supervisor profile updated successfully.");
        }

        elseif ($action === 'change_password') {
            $supervisor_id = (int)($_POST['supervisor_id'] ?? 0);
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if ($supervisor_id <= 0 || strlen($password) < 8) {
                throw new Exception("Password must contain at least 8 characters.");
            }

            if ($password !== $confirm_password) {
                throw new Exception("Passwords do not match.");
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "UPDATE kitchen_supervisors
                 SET password = ?
                 WHERE id = ? AND hotel_id = ?"
            );
            $stmt->bind_param("sii", $hashedPassword, $supervisor_id, $hotel_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                setKitchenMessage("Supervisor password changed successfully.");
            } else {
                throw new Exception("Unable to update the password.");
            }
        }

        else {
            throw new Exception("Invalid action.");
        }

    } catch (mysqli_sql_exception $ex) {
        if ($ex->getCode() === 1062) {
            setKitchenMessage("This email address is already registered.", "error");
        } else {
            setKitchenMessage("A database error occurred. Please try again.", "error");
        }
    } catch (Exception $ex) {
        setKitchenMessage($ex->getMessage(), "error");
    }

    redirectKitchen();
}

$stmt = $conn->prepare(
    "SELECT id, name, email, created_at
     FROM kitchen_supervisors
     WHERE hotel_id = ?
     LIMIT 1"
);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$supervisor = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Kitchen | <?= e($hotel['hotel_name']); ?></title>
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
/* SIDEBAR */
.sidebar {
    width: 260px;
    min-width: 260px;
    background: #020617;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    overflow-y: auto;
    border-right: 1px solid #1e293b;
    z-index: 1000;
}


.sidebar h2 {
    text-align: center;
    color: #38bdf8;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.5;
    overflow-wrap: anywhere;
    margin-bottom: 45px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin-bottom: 10px;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;
    white-space: nowrap;
    color: #cbd5e1;
    text-decoration: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
}

.nav-icon {
    width: 22px;
    min-width: 22px;
    text-align: center;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: #1e293b;
    color: #38bdf8;
}

.sidebar .sidebar-bottom {
    margin-top: auto;
    padding-top: 25px;
}

.sidebar .sidebar-bottom a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #fca5a5;
    text-decoration: none;
    padding: 13px 12px;
    border-radius: 9px;
    font-size: 14px;
}

.sidebar .sidebar-bottom a:hover {
    background: #1e293b;
    color: #f87171;
}

/* MAIN CONTENT */
.main-content {
    margin-left: 260px;
    padding: 40px 25px;
    min-height: 100vh;
}

.page-container {
    max-width: 1250px;
    margin: 0 auto;
}

/* PAGE HEADER */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding-bottom: 25px;
    border-bottom: 1px solid #1e293b;
    margin-bottom: 30px;
}

.page-header h1 {
    color: #38bdf8;
    font-size: 30px;
    font-weight: 600;
    margin-bottom: 8px;
}

.page-header p {
    color: #94a3b8;
    font-size: 14px;
    line-height: 1.7;
}

.workspace-badge {
    padding: 10px 16px;
    background: rgba(56,189,248,.09);
    border: 1px solid rgba(56,189,248,.2);
    border-radius: 30px;
    color: #38bdf8;
    font-size: 12px;
    white-space: nowrap;
}

/* SUMMARY CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.card {
    background: linear-gradient(145deg, #111f35, #020617);
    border: 1px solid #26364d;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,.2);
    transition: .25s;
}

.card:hover {
    transform: translateY(-4px);
    border-color: rgba(56,189,248,.45);
}

.card h3 {
    color: #94a3b8;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 15px;
}

.card p {
    color: #f8fafc;
    font-size: 23px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.card span {
    display: block;
    color: #64748b;
    font-size: 12px;
    margin-top: 10px;
}

/* CONTENT PANELS */
.content-card {
    margin-top: 25px;
    padding: 30px;
    background: #020617;
    border: 1px solid #1e293b;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,.25);
}

.content-card h2 {
    color: #f8fafc;
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 10px;
}

.panel-description {
    color: #94a3b8;
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 25px;
}

/* REGISTRATION FORM */
.registration-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.form-group {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    color: #cbd5e1;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 10px;
}

.form-group input {
    width: 100%;
    height: 52px;
    padding: 0 16px;
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 10px;
    color: #f8fafc;
    outline: none;
    font-size: 14px;
    transition: .25s;
}

.form-group input:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56,189,248,.12);
}

.form-group input::placeholder {
    color: #64748b;
}

.form-submit {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding-top: 8px;
}

.form-submit p {
    color: #64748b;
    font-size: 12px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 22px;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: #020617;
    border: none;
    border-radius: 9px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: .25s;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(14,165,233,.2);
}

.btn-secondary {
    background: #1e293b;
    color: #38bdf8;
    border: 1px solid #334155;
}

.btn-danger {
    background: #7f1d1d;
    color: #fecaca;
}

/* DETAILS */
.details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.detail-item {
    background: #0f172a;
    border: 1px solid #1e293b;
    padding: 20px;
    border-radius: 11px;
    overflow-wrap: anywhere;
}

.detail-item span {
    display: block;
    color: #94a3b8;
    font-size: 12px;
    margin-bottom: 9px;
}

.detail-item strong {
    color: #f8fafc;
    font-size: 15px;
    font-weight: 500;
}

.info-text {
    color: #94a3b8;
    font-size: 13px;
    line-height: 1.8;
    margin-top: 12px;
}

.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 25px;
}

/* Modals */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.75);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-content {
    background: #020617;
    width: 100%;
    max-width: 450px;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #1e293b;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-content h2 {
    color: #38bdf8;
    margin-bottom: 20px;
    font-size: 20px;
}

.modal-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* Responsive */
@media(max-width:768px) {
    .sidebar {
        position: relative;
        width: 100%;
        min-width: 100%;
        height: auto;
    }

    .main-content {
        margin-left: 0;
        padding: 20px;
    }
}

@media(max-width: 420px) {
    .cards {
        grid-template-columns: 1fr;
    }

    .content-card {
        padding: 18px;
    }
}

@media(max-width: 1000px) {
    .main-content {
        padding: 30px 22px;
    }

    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 768px) {
    body {
        display: block;
    }

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 20px 15px;
    }

    .sidebar h2 {
        margin-bottom: 22px;
    }

    .sidebar ul {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .sidebar ul li {
        margin-bottom: 0;
    }

    .sidebar .sidebar-bottom {
        margin-top: 15px;
    }

    .main-content {
        margin-left: 0;
        padding: 25px 16px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .registration-form,
    .details {
        grid-template-columns: 1fr;
    }

    .form-submit {
        align-items: stretch;
        flex-direction: column;
    }

    .form-submit .btn {
        width: 100%;
    }

    .content-card {
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="sidebar">

    <h2><?= e($hotel['hotel_name']); ?></h2>

    <ul>
        <li>
            <a href="manager_dashboard.php">
                <span class="nav-icon">🏠</span>
                Dashboard
            </a>
        </li>

        <li>
            <a href="view_order.php">
                <span class="nav-icon">📦</span>
                View Orders
            </a>
        </li>

        <li>
            <a href="manager_menu.php">
                <span class="nav-icon">🍽️</span>
                Manage Menu
            </a>
        </li>

        <li>
            <a href="manage_tables.php">
                <span class="nav-icon">🪑</span>
                Manage Tables
            </a>
        </li>

        <li>
            <a href="manage_kitchen.php" class="active">
                <span class="nav-icon">👨‍🍳</span>
                Manage Kitchen
            </a>
        </li>

        <li>
            <a href="manager_inventory.php">
                <span class="nav-icon">📋</span>
                Ingredients
            </a>
        </li>

        <li>
            <a href="manager_inventory_analytics.php">
                <span class="nav-icon">📊</span>
                Inventory Analytics
            </a>
        </li>

        <li>
            <a href="manager_profile.php">
                <span class="nav-icon">👤</span>
                Profile
            </a>
        </li>

        <li>
            <a href="../logout.php">
                <span class="nav-icon">🔒</span>
                Logout
            </a>
        </li>
    </ul>

</div>


<div class="main-content">

    <div class="page-container">

    <header class="page-header">
        <div>
            <h1>Kitchen Management</h1>
            <p>
                Manage your Kitchen Supervisor, account credentials
                and kitchen operations.
            </p>
        </div>

        <div class="workspace-badge">
            ● Manager Workspace
        </div>
    </header>

    <?php if ($message !== ''): ?>
        <div class="alert <?= e($message_type); ?>">
            <?= e($message); ?>
        </div>
    <?php endif; ?>

    <section class="cards">

        <div class="card">
            <h3>Kitchen Supervisor</h3>
            <p><?= $supervisor ? 'Assigned' : 'Not Assigned'; ?></p>
            <span>Supervisor availability</span>
        </div>

        <div class="card">
            <h3>Supervisor Name</h3>
            <p><?= $supervisor ? e($supervisor['name']) : 'Not available'; ?></p>
            <span>Assigned to your restaurant</span>
        </div>

        <div class="card">
            <h3>Kitchen Access</h3>
            <p><?= $supervisor ? 'Created' : 'Not Created'; ?></p>
            <span>Kitchen Supervisor account</span>
        </div>

    </section>

    <?php if (!$supervisor): ?>

    <div class="content-card">

        <h2>👨‍🍳 Register Kitchen Supervisor</h2>

        <p class="panel-description">
            Create a dedicated supervisor account for your restaurant.
            The supervisor will use these credentials to access the
            Kitchen Dashboard and coordinate order preparation.
        </p>

        <form method="POST" class="registration-form">

            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action" value="register">

            <div class="form-group">
                <label>Supervisor Name</label>
                <input
                    type="text"
                    name="name"
                    placeholder="Enter full name"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input
                    type="email"
                    name="email"
                    placeholder="supervisor@example.com"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label>Login Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Minimum 8 characters"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-submit">
                <p>Use a strong password with at least 8 characters.</p>

                <button type="submit" class="btn">
                    + Register Supervisor
                </button>
            </div>

        </form>

    </div>

<?php else: ?>

        <div class="content-card">
            <h2>👨‍🍳 Kitchen Supervisor Details</h2>

            <div class="details">
                <div class="detail-item">
                    <span>Supervisor Name</span>
                    <strong><?= e($supervisor['name']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Email Address</span>
                    <strong><?= e($supervisor['email']); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Account Created</span>
                    <strong><?= e(date('d M Y', strtotime($supervisor['created_at']))); ?></strong>
                </div>

                <div class="detail-item">
                    <span>Account Status</span>
                    <strong><span class="status">Registered</span></strong>
                </div>
            </div>

            <div class="action-buttons">
                <button type="button" class="btn" onclick="openModal('editModal')">
                    Edit Profile
                </button>

                <button type="button" class="btn btn-secondary" onclick="openModal('passwordModal')">
                    Change Password
                </button>

                <a href="../hotel_kitchen/kitchen_dashboard.php" class="btn btn-secondary">
                    Kitchen Dashboard
                </a>
            </div>
        </div>

        <div class="content-card">
            <h2>Kitchen Management</h2>

            <p class="info-text">
                Your Kitchen Supervisor can access the Kitchen Dashboard to view incoming
                orders, check table details and update order preparation status.
                Billing and payment management remain under the Manager Dashboard.
            </p>
        </div>

        <!-- Edit supervisor profile -->
        <div class="modal" id="editModal">
            <div class="modal-content">
                <h2>Edit Supervisor Profile</h2>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
                    <input type="hidden" name="action" value="update_profile">
                    <input type="hidden" name="supervisor_id" value="<?= (int)$supervisor['id']; ?>">

                    <div class="form-group">
                        <label>Supervisor Name</label>
                        <input type="text" name="name" value="<?= e($supervisor['name']); ?>" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?= e($supervisor['email']); ?>" maxlength="100" required>
                    </div>

                    <div class="modal-actions">
                        <button type="submit" class="btn">Save Changes</button>
                        <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change supervisor password -->
        <div class="modal" id="passwordModal">
            <div class="modal-content">
                <h2>Change Supervisor Password</h2>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
                    <input type="hidden" name="action" value="change_password">
                    <input type="hidden" name="supervisor_id" value="<?= (int)$supervisor['id']; ?>">

                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password" minlength="8" placeholder="Enter new password" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" minlength="8" placeholder="Confirm new password" required>
                    </div>

                    <div class="modal-actions">
                        <button type="submit" class="btn">Update Password</button>
                        <button type="button" class="btn btn-secondary" onclick="closeModal('passwordModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

    <?php endif; ?>
</div> <!-- End of page-container -->
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

document.querySelectorAll('.modal').forEach(function(modal) {
    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
