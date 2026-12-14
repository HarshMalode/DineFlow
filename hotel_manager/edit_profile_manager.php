
<?php
session_start();
include '../db.php';

if (!isset($_SESSION['hotel_id']) || ($_SESSION['role'] ?? '') !== 'manager') {
    header("Location: ../login.php");
    exit();
}

$hotel_id = (int) $_SESSION['hotel_id'];
$message = "";

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Fetch manager and hotel details
$stmt = $conn->prepare("SELECT * FROM managers WHERE hotel_id = ? LIMIT 1");
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$manager = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT * FROM hotels WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$hotel = $stmt->get_result()->fetch_assoc();

if (!$manager || !$hotel) {
    exit("Manager or hotel details could not be found.");
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $new_name = trim($_POST['username'] ?? '');
    $image_name = $hotel['image'] ?? 'default.png';

    if ($new_name === '') {
    $message = "Manager name cannot be empty.";
    } else {
        $upload_success = true;
        $new_image_name = $image_name;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $message = "Image upload failed. Please try again.";
                $upload_success = false;
            } elseif ($_FILES['image']['size'] > 3 * 1024 * 1024) {
                $message = "Image must be smaller than 3 MB.";
                $upload_success = false;
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime_type = $finfo->file($_FILES['image']['tmp_name']);

                $allowed_types = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowed_types[$mime_type])) {
                    $message = "Only JPG, PNG and WEBP images are allowed.";
                    $upload_success = false;
                } else {
                    $upload_dir = realpath(__DIR__ . '/../uploads');

                    if ($upload_dir === false) {
                        $message = "Upload directory was not found.";
                        $upload_success = false;
                    } else {
                        $new_image_name = bin2hex(random_bytes(16)) . '.' . $allowed_types[$mime_type];
                        $upload_path = $upload_dir . DIRECTORY_SEPARATOR . $new_image_name;

                        if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                            $message = "Unable to save the uploaded image.";
                            $upload_success = false;
                        }
                    }
                }
            }
        }

        if ($upload_success) {
            try {
                $conn->begin_transaction();

                // Update manager name
            $stmt = $conn->prepare(
                "UPDATE managers SET name = ? WHERE hotel_id = ?"
            );
            $stmt->bind_param("si", $new_name, $hotel_id);
            $stmt->execute();
            $stmt->close();

            // Update hotel image only
            $stmt = $conn->prepare(
                "UPDATE hotels SET image = ? WHERE id = ?"
            );
            $stmt->bind_param("si", $new_image_name, $hotel_id);
            $stmt->execute();
            $stmt->close();

                $conn->commit();

                header("Location: edit_profile_manager.php?success=1");
                exit();

            } catch (Throwable $error) {
                $conn->rollback();
                $message = "Profile update failed. Please try again.";
            }
        }
    }
}

if (isset($_GET['success'])) {
    $message = "Profile updated successfully!";
    $stmt = $conn->prepare("SELECT * FROM managers WHERE hotel_id = ? LIMIT 1");
    $stmt->bind_param("i", $hotel_id);
    $stmt->execute();
    $manager = $stmt->get_result()->fetch_assoc();

    $stmt = $conn->prepare("SELECT * FROM hotels WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $hotel_id);
    $stmt->execute();
    $hotel = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile | DineFlow</title>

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
    width: 220px;
    height: 100vh;
    background: #020617;
    padding: 30px 15px;
    position: fixed;
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    box-shadow: 2px 0 15px rgba(0,0,0,0.35);
    z-index: 100;
}

.sidebar h2 {
    color: #38bdf8;
    text-align: center;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 38px;
    letter-spacing: 0.5px;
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
}

.sidebar-nav li {
    margin-bottom: 10px;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 12px;
    min-height: 48px;
    border-radius: 9px;
    color: #cbd5f5;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: 0.25s;
}

.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: #1e293b;
    color: #38bdf8;
}

.nav-icon {
    width: 23px;
    text-align: center;
    font-size: 20px;
}

.sidebar-bottom {
    margin-top: auto;
}

/* Main Content */
.main-content {
    margin-left: 220px;
    padding: 38px 40px;
    width: calc(100% - 220px);
    min-height: 100vh;
}

.page-container {
    max-width: 1100px;
    margin: 0 auto;
}

/* Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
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

/* Main Grid */
.profile-layout {
    display: grid;
    grid-template-columns: 0.85fr 1.5fr;
    gap: 24px;
    align-items: start;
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

/* Profile Preview */
.profile-preview {
    text-align: center;
}

.profile-image-wrap {
    width: 145px;
    height: 145px;
    margin: 12px auto 20px;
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
    bottom: 7px;
    right: 7px;
    width: 19px;
    height: 19px;
    background: #22c55e;
    border: 3px solid #111c30;
    border-radius: 50%;
}

.profile-preview h3 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 5px;
    overflow-wrap: anywhere;
}

.profile-preview .role {
    color: #38bdf8;
    font-size: 12px;
    font-weight: 500;
}

.preview-divider {
    height: 1px;
    background: #263449;
    margin: 24px 0;
}

.preview-info {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    font-size: 12px;
    margin-bottom: 15px;
    text-align: left;
}

.preview-info span:first-child {
    color: #94a3b8;
}

.preview-info span:last-child {
    color: #e2e8f0;
    font-weight: 500;
    text-align: right;
    overflow-wrap: anywhere;
}

/* Form */
.form-group {
    margin-bottom: 21px;
}

.form-group label {
    display: block;
    color: #cbd5e1;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 9px;
}

.form-control {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #334155;
    border-radius: 9px;
    background: #020617;
    color: #f8fafc;
    font-size: 13px;
    outline: none;
    transition: 0.25s;
}

.form-control:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56,189,248,0.10);
}

.form-control[type="file"] {
    padding: 11px;
    cursor: pointer;
}

.form-control::file-selector-button {
    background: #1e293b;
    border: none;
    color: #38bdf8;
    padding: 8px 12px;
    border-radius: 6px;
    margin-right: 12px;
    cursor: pointer;
}

.field-hint {
    display: block;
    color: #64748b;
    font-size: 11px;
    margin-top: 8px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 28px;
}

.btn-primary {
    background: #38bdf8;
    color: #020617;
    border: none;
    border-radius: 9px;
    padding: 13px 24px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.25s;
}

.btn-primary:hover {
    background: #0ea5e9;
    transform: translateY(-1px);
}

/* Messages */
.alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 22px;
    font-size: 13px;
}

.alert-success {
    background: rgba(34,197,94,0.10);
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.25);
}

.alert-error {
    background: rgba(239,68,68,0.10);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.25);
}

/* Responsive */
@media(max-width: 950px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }

    .profile-preview {
        max-width: 100%;
    }
}

@media(max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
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
    }

    .sidebar-bottom {
        margin-top: 10px;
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
}
</style>
</head>

<body>

<!-- Sidebar -->
<aside class="sidebar">
    <h2><?= e($hotel['hotel_name'] ?? 'Restaurant') ?></h2>

    <div class="nav-label">MANAGEMENT</div>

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
            <a href="manager_profile.php" class="active">
                <span class="nav-icon">👤</span> Profile
            </a>
        </li>
    </ul>

    <div class="sidebar-bottom">
        <ul class="sidebar-nav">
            <li>
                <a href="../logout.php">
                    <span class="nav-icon">🔒</span> Logout
                </a>
            </li>
        </ul>
    </div>
</aside>

<!-- Main Content -->
<main class="main-content">
<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Edit Profile</h1>
            <p>Manage your restaurant manager account and profile information.</p>
        </div>

        <div class="header-tag">MANAGER ACCOUNT</div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert <?= isset($_GET['success']) ? 'alert-success' : 'alert-error' ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <div class="profile-layout">

        <!-- Profile Preview -->
        <section class="panel profile-preview">
            <h2 class="panel-title">Profile Overview</h2>
            <p class="panel-subtitle">Your current account information</p>

            <div class="profile-image-wrap">
                <img
                    src="../uploads/<?= rawurlencode($hotel['image'] ?? 'default.png') ?>"
                    alt="Manager profile"
                    class="profile-img"
                >
                <span class="profile-status"></span>
            </div>

            <h3><?= e($manager['name'] ?? '') ?></h3>
            <p class="role">Restaurant Manager</p>

            <div class="preview-divider"></div>

            <div class="preview-info">
                <span>Restaurant</span>
                <span><?= e($hotel['hotel_name'] ?? '') ?></span>
            </div>

            <div class="preview-info">
                <span>Account ID</span>
                <span>#<?= e($manager['id'] ?? '') ?></span>
            </div>
        </section>

        <!-- Edit Form -->
        <section class="panel">
            <h2 class="panel-title">Personal Information</h2>
            <p class="panel-subtitle">Update your manager profile details below.</p>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="username">Manager Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        value="<?= e($manager['name'] ?? '') ?>"
                        placeholder="Enter manager username"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="image">Profile Image</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >
                    <span class="field-hint">
                        Supported formats: JPG, PNG, WEBP. Maximum file size: 3 MB.
                    </span>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update_profile" class="btn-primary">
                        Save Changes
                    </button>
                </div>

            </form>
        </section>

    </div>
</div>
</main>

</body>
</html>
