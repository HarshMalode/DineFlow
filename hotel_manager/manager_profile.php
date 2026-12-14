
<?php
session_start();
include '../db.php';

if (!isset($_SESSION['hotel_id']) || ($_SESSION['role'] ?? '') !== 'manager') {
    header("Location: ../login.php");
    exit();
}

$hotel_id = (int) $_SESSION['hotel_id'];

// Fetch manager details
$stmt = $conn->prepare("SELECT * FROM managers WHERE hotel_id = ? LIMIT 1");
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$manager = $stmt->get_result()->fetch_assoc();

// Fetch hotel information
$stmt = $conn->prepare(
    "SELECT hotel_name, location, image FROM hotels WHERE id = ? LIMIT 1"
);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$hotel = $stmt->get_result()->fetch_assoc();

if (!$manager || !$hotel) {
    exit("Manager or hotel details could not be found.");
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$image = !empty($hotel['image']) ? $hotel['image'] : 'default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manager Profile | DineFlow</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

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

    background: #020617;
    border-right: 1px solid #1e293b;

    padding: 25px 15px;

    display: flex;
    flex-direction: column;

    overflow-y: auto;
    overflow-x: hidden;

    box-sizing: border-box;
    box-shadow: 2px 0 15px rgba(0,0,0,0.25);

    z-index: 1000;
}

.sidebar h2 {
    width: 100%;
    text-align: center;
    color: #38bdf8;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 30px;
    letter-spacing: 0.5px;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.nav-label {
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.2px;
    padding: 0 12px;
    margin-bottom: 13px;
}

.sidebar-nav {
    list-style: none;
    padding: 0;
    margin: 0;
    width: 100%;
}

.sidebar-nav li {
    width: 100%;
    margin-bottom: 8px;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 12px;

    width: 100%;
    min-height: 46px;
    padding: 11px 12px;

    box-sizing: border-box;
    border-radius: 9px;

    color: #cbd5e1;
    text-decoration: none;

    font-size: 13px;
    font-weight: 500;

    white-space: nowrap;
    transition: background 0.25s, color 0.25s;
}

.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: #1e293b;
    color: #38bdf8;
}

.nav-icon {
    width: 23px;
    min-width: 23px;
    text-align: center;
    font-size: 19px;
    line-height: 1;
}

.sidebar-bottom {
    margin-top: auto;
}

/* ===== MAIN CONTENT ===== */

.main-content {
    margin-left: 260px;
    width: calc(100% - 260px);
    min-height: 100vh;

    padding: 38px 40px;
    box-sizing: border-box;
}

.page-container {
    width: 100%;
    max-width: 1150px;
    margin: 0 auto;
}

/* Page Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    margin-bottom: 30px;
}

.page-header h1 {
    font-size: 27px;
    font-weight: 600;
    margin-bottom: 5px;
}

.page-header p {
    color: #94a3b8;
    font-size: 13px;
}

.header-tag {
    background: rgba(56,189,248,0.10);
    color: #38bdf8;
    border: 1px solid rgba(56,189,248,0.2);
    padding: 9px 16px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 500;
}

/* Profile Layout */
.profile-layout {
    display: grid;
    grid-template-columns: 0.85fr 1.5fr;
    gap: 24px;
    align-items: stretch;
}

.panel {
    background: #111c30;
    border: 1px solid #263449;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.18);
}

.panel-title {
    font-size: 17px;
    font-weight: 600;
    margin-bottom: 6px;
}

.panel-subtitle {
    color: #94a3b8;
    font-size: 12px;
    margin-bottom: 25px;
}

/* Profile Overview */
.profile-overview {
    text-align: center;
}

.profile-image-wrap {
    width: 150px;
    height: 150px;
    margin: 15px auto 20px;
    position: relative;
}

.profile-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #38bdf8;
    background: #020617;
}

.profile-status {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 19px;
    height: 19px;
    background: #22c55e;
    border: 3px solid #111c30;
    border-radius: 50%;
}

.profile-overview h2 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 5px;
    overflow-wrap: anywhere;
}

.profile-role {
    color: #38bdf8;
    font-size: 12px;
    font-weight: 500;
}

.profile-divider {
    height: 1px;
    background: #263449;
    margin: 25px 0;
}

.profile-note {
    color: #94a3b8;
    font-size: 12px;
    line-height: 1.8;
}

/* Information Details */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.info-item {
    background: #020617;
    border: 1px solid #263449;
    border-radius: 11px;
    padding: 17px;
    min-width: 0;
    transition: 0.25s;
}

.info-item:hover {
    border-color: #38bdf8;
    transform: translateY(-2px);
}

.info-label {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 9px;
}

.info-value {
    display: block;
    color: #e2e8f0;
    font-size: 14px;
    font-weight: 500;
    overflow-wrap: anywhere;
}

.info-icon {
    font-size: 19px;
    margin-bottom: 10px;
    display: block;
}

/* Edit Profile Button */
.profile-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 25px;
}

.edit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    background: #38bdf8;
    color: #020617;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    padding: 13px 23px;
    border-radius: 9px;
    transition: 0.25s;
}

.edit-btn:hover {
    background: #0ea5e9;
    transform: translateY(-2px);
}

/* Responsive */

@media(max-width: 950px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 768px) {
    .sidebar {
        position: relative;
        top: auto;
        left: auto;

        width: 100%;
        min-width: 100%;
        max-width: 100%;

        height: auto;
        min-height: auto;

        padding: 20px 15px;
    }

    .sidebar h2 {
        margin-bottom: 20px;
    }

    .sidebar-nav {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
    }

    .sidebar-nav li {
        margin: 0;
    }

    .sidebar-nav a {
        font-size: 12px;
        padding: 11px 8px;
        gap: 8px;
    }

    .nav-icon {
        font-size: 17px;
        width: 20px;
        min-width: 20px;
    }

    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 25px 16px;
    }

    .page-header h1 {
        font-size: 23px;
    }

    .panel {
        padding: 22px 18px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}

</style>
</head>

<body>

<!-- Sidebar -->
<aside class="sidebar">

    <h2><?= e($hotel['hotel_name'] ?? 'Restaurant') ?></h2>

    <ul class="sidebar-nav">
        <li>
            <a href="manager_dashboard.php">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
        </li>

        <li>
            <a href="view_order.php">
                <span class="nav-icon">📦</span> View Orders
            </a>
        </li>

        <li>
            <a href="manager_menu.php">
                <span class="nav-icon">🍽️</span> Manage Menu
            </a>
        </li>

        <li>
            <a href="manage_tables.php">
                <span class="nav-icon">🪑</span> Manage Tables
            </a>
        </li>

        <li>
            <a href="manage_kitchen.php">
                <span class="nav-icon">👨‍🍳</span> Manage Kitchen
            </a>
        </li>

        <li>
            <a href="manager_inventory.php">
                <span class="nav-icon">📋</span> Ingredients
            </a>
        </li>

        <li>
            <a href="manager_inventory_analytics.php">
                <span class="nav-icon">📊</span> Inventory Analytics
            </a>
        </li>

        <li>
            <a href="profile.php" class="active">
                <span class="nav-icon">👤</span> Profile
            </a>
        </li>

        <li>
            <a href="../logout.php">
                <span class="nav-icon">🔒</span> Logout
            </a>
        </li>
    </ul>

</aside>

<!-- Main Content -->
<main class="main-content">
<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Manager Profile</h1>
            <p>View your account details and restaurant information.</p>
        </div>

        <div class="header-tag">MANAGER ACCOUNT</div>
    </div>

    <div class="profile-layout">

        <!-- Profile Overview -->
        <section class="panel profile-overview">
            <h2 class="panel-title">Profile Overview</h2>
            <p class="panel-subtitle">Your account identity</p>

            <div class="profile-image-wrap">
                <img
                    src="../uploads/<?= rawurlencode($image) ?>"
                    alt="Profile Image"
                    class="profile-img"
                >
                <span class="profile-status"></span>
            </div>

            <h2><?= e($manager['name'] ?? 'Manager') ?></h2>
            <p class="profile-role">Restaurant Manager</p>

            <div class="profile-divider"></div>

            <p class="profile-note">
                Welcome to DineFlow. Manage your restaurant operations
                and keep your account information up to date.
            </p>
        </section>

        <!-- Account Information -->
        <section class="panel">
            <h2 class="panel-title">Account Information</h2>
            <p class="panel-subtitle">Your registered manager and restaurant details.</p>

            <div class="info-grid">

                <div class="info-item">
                    <span class="info-icon">👤</span>
                    <span class="info-label">Manager Name</span>
                    <span class="info-value"><?= e($manager['name'] ?? 'N/A') ?></span>
                </div>

                <div class="info-item">
                    <span class="info-icon">🏨</span>
                    <span class="info-label">Restaurant Name</span>
                    <span class="info-value"><?= e($hotel['hotel_name'] ?? 'N/A') ?></span>
                </div>

                <div class="info-item">
                    <span class="info-icon">📍</span>
                    <span class="info-label">Restaurant Location</span>
                    <span class="info-value"><?= e($hotel['location'] ?? 'N/A') ?></span>
                </div>

                <div class="info-item">
                    <span class="info-icon">📅</span>
                    <span class="info-label">Account Created</span>
                    <span class="info-value"><?= e($manager['created_at'] ?? 'N/A') ?></span>
                </div>

                <div class="info-item">
                    <span class="info-icon">🆔</span>
                    <span class="info-label">Manager Account ID</span>
                    <span class="info-value">#<?= e($manager['id'] ?? 'N/A') ?></span>
                </div>

                <div class="info-item">
                    <span class="info-icon">🔐</span>
                    <span class="info-label">Account Type</span>
                    <span class="info-value">Manager</span>
                </div>

            </div>

            <div class="profile-actions">
                <a href="edit_profile_manager.php" class="edit-btn">
                    ✏️ Edit Profile
                </a>
            </div>
        </section>

    </div>

</div>
</main>

</body>
</html>
