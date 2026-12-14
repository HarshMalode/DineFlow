
<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // To Check Admin and Customer accounts
    $stmt = $conn->prepare(
        "SELECT id, username, password, role
         FROM users WHERE username = ? LIMIT 1"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {

        if ($password === $user['password']) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                unset($_SESSION['pending_qr_token']);
                header("Location: Admin/admin_dashboard.php");
                exit;
            }

            // Existing QR customer login
            if (
                $user['role'] === 'user' &&
                !empty($_SESSION['pending_qr_token'])
            ) {

                $qr_token = $_SESSION['pending_qr_token'];

                $qr_stmt = $conn->prepare("
                    SELECT id AS table_id, hotel_id, table_number
                    FROM restaurant_tables
                    WHERE qr_token = ? AND status = 'Active'
                    LIMIT 1
                ");

                $qr_stmt->bind_param("s", $qr_token);
                $qr_stmt->execute();

                $qr_table = $qr_stmt->get_result()->fetch_assoc();
                $qr_stmt->close();

                if ($qr_table) {

                    $_SESSION['qr_hotel_id'] = $qr_table['hotel_id'];
                    $_SESSION['qr_table_id'] = $qr_table['table_id'];
                    $_SESSION['qr_table_number'] = $qr_table['table_number'];

                    unset($_SESSION['pending_qr_token']);

                    header(
                        "Location: customer/menu.php?hotel_id=" .
                        urlencode($qr_table['hotel_id'])
                    );
                    exit;
                }

                unset($_SESSION['pending_qr_token']);
                unset($_SESSION['qr_hotel_id']);
                unset($_SESSION['qr_table_id']);
                unset($_SESSION['qr_table_number']);

                $error = "Invalid or inactive table QR code.";
            }

            if (!isset($error)) {
                header("Location: customer/dashboard.php");
                exit;
            }

        } else {
            $error = "Invalid password!";
        }

    } else {

        // To Check Manager account
        $stmt2 = $conn->prepare(
            "SELECT id, name, password, hotel_id
             FROM managers WHERE name = ? LIMIT 1"
        );
        $stmt2->bind_param("s", $username);
        $stmt2->execute();

        $manager = $stmt2->get_result()->fetch_assoc();
        $stmt2->close();

        if ($manager) {

            if ($password === $manager['password']) {

                unset($_SESSION['pending_qr_token']);

                $_SESSION['user_id'] = $manager['id'];
                $_SESSION['username'] = $manager['name'];
                $_SESSION['role'] = 'manager';
                $_SESSION['hotel_id'] = $manager['hotel_id'];

                header("Location: hotel_manager/manager_dashboard.php");
                exit;

            } else {
                $error = "Invalid password!";
            }

        } else {

            // To Check Kitchen Supervisor account using email
            $stmt3 = $conn->prepare(
                "SELECT id, name, email, password, hotel_id
                 FROM kitchen_supervisors
                 WHERE email = ? LIMIT 1"
            );
            $stmt3->bind_param("s", $username);
            $stmt3->execute();

            $supervisor = $stmt3->get_result()->fetch_assoc();
            $stmt3->close();

            if ($supervisor) {

                if (password_verify($password, $supervisor['password'])) {

                    unset($_SESSION['pending_qr_token']);

                    $_SESSION['user_id'] = $supervisor['id'];
                    $_SESSION['username'] = $supervisor['name'];
                    $_SESSION['role'] = 'kitchen';
                    $_SESSION['hotel_id'] = $supervisor['hotel_id'];
                    $_SESSION['kitchen_supervisor_id'] = $supervisor['id'];

                    header("Location: hotel_kitchen/kitchen_dashboard.php");
                    exit;

                } else {
                    $error = "Invalid password!";
                }

            } else {
                $error = "Invalid username or email!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DineFlow Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    min-height: 100vh;
    height: 100vh;
    padding: 20px 4%;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    color: #e5e7eb;

    background:
        linear-gradient(rgba(3,12,25,0.40), rgba(3,12,25,0.40)),
        url('assets/Images/hotel2.jpg')
        center center / cover no-repeat;
}

.main-container {
    width: 100%;
    max-width: 1450px;
    height: 100%;
    max-height: 900px;
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    align-items: center;
    background: transparent;
}

/* LEFT INFORMATION SECTION */
.left-panel {
    display: flex;
    flex-direction: column;
    justify-content: space-evenly;
    padding: 35px 45px;
    min-height: 0;
    background: transparent;
}

.brand {
    display: flex;
    align-items: center;
    gap: 13px;
}

.brand img {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 12px;
}

.brand h2 {
    color: #38bdf8;
    font-size: 28px;
    font-weight: 700;
}

.tagline {
    color: #bae6fd;
    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-top: 8px;
}

.welcome-badge {
    display: inline-block;
    width: fit-content;
    padding: 9px 17px;
    margin-bottom: 20px;
    color: #7dd3fc;
    background: rgba(14,165,233,0.15);
    border: 1px solid rgba(56,189,248,0.35);
    border-radius: 30px;
    font-size: 12px;
}

.hero-content h1 {
    color: #ffffff;
    font-size: clamp(32px, 4vw, 53px);
    line-height: 1.2;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero-content h1 span {
    color: #38bdf8;
}

.hero-content p {
    color: #e2e8f0;
    font-size: 15px;
    line-height: 1.9;
    max-width: 520px;
}

/* Features of DineFlow */
.features {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 13px;
    margin-top: 30px;
}

.feature-card {
    padding: 19px 12px;
    background: rgba(3,17,38,0.72);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 13px;
    backdrop-filter: blur(8px);
}

.feature-card i {
    color: #38bdf8;
    font-size: 21px;
    margin-bottom: 12px;
}

.feature-card h4 {
    color: #ffffff;
    font-size: 12px;
    margin-bottom: 7px;
}

.feature-card p {
    color: #cbd5e1;
    font-size: 10px;
    line-height: 1.6;
}

.right-panel {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    min-height: 0;
    background: transparent;
}

/* Login Container */
.login-container {
    width: 100%;
    max-width: 450px;
    padding: 38px 35px;
    background: rgba(3,17,38,0.95);
    border: 1px solid rgba(148,163,184,0.25);
    border-radius: 22px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.55);
    backdrop-filter: blur(16px);
    text-align: center;
}

.login-logo {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
}

.login-logo img {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 10px;
}

.login-logo h2 {
    color: #38bdf8;
    font-size: 27px;
    font-weight: 700;
}

.login-container h3 {
    color: #ffffff;
    font-size: 25px;
    margin-bottom: 8px;
}

.login-subtitle {
    color: #94a3b8;
    font-size: 13px;
    margin-bottom: 25px;
}

/* Errors */
.error {
    background: rgba(248,113,113,0.15);
    color: #fca5a5;
    border: 1px solid rgba(248,113,113,0.3);
    padding: 11px;
    margin-bottom: 17px;
    border-radius: 9px;
    font-size: 13px;
}

.input-group {
    position: relative;
    margin: 15px 0;
}

.input-group i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #7dd3fc;
}

.login-container input {
    width: 100%;
    padding: 15px 15px 15px 45px;
    border-radius: 10px;
    border: 1px solid #1e3a5f;
    background: #07182b;
    color: #ffffff;
    font-size: 14px;
    transition: 0.3s;
}

.login-container input::placeholder {
    color: #94a3b8;
}

.login-container input:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 10px rgba(56,189,248,0.2);
}

/* Login button */
.login-container button {
    width: 100%;
    padding: 14px;
    margin-top: 15px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg,#38bdf8,#0ea5e9);
    color: #031525;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.login-container button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(56,189,248,0.3);
}

/* Footer */
.login-footer {
    margin-top: 22px;
    color: #94a3b8;
    font-size: 13px;
}

.login-footer a {
    color: #38bdf8;
    text-decoration: none;
    font-weight: 600;
}

.login-footer a:hover {
    text-decoration: underline;
}

/* Home button */
.home-btn {
    position: fixed;
    top: 20px;
    right: 25px;
    padding: 9px 18px;
    background: rgba(3,17,38,0.85);
    color: #ffffff;
    border: 1px solid rgba(255,255,255,0.35);
    text-decoration: none;
    border-radius: 30px;
    font-size: 12px;
    z-index: 1000;
    transition: 0.3s;
}

.home-btn:hover {
    background: #0ea5e9;
    color: #031525;
}

/* TABLET */
@media(max-width: 800px) {
    body {
        height: auto;
        min-height: 100vh;
        padding: 25px 16px;
        overflow-x: hidden;
        overflow-y: auto;
        background-attachment: scroll;
    }

    .main-container {
        height: auto;
        max-height: none;
        max-width: 600px;
        grid-template-columns: 1fr;
    }

    .left-panel {
        padding: 30px 20px;
        gap: 25px;
    }

    .right-panel {
        padding: 15px 10px 30px;
    }

    .login-container {
        max-width: 500px;
    }
}

/* MOBILE */
@media(max-width: 480px) {
    body {
        padding: 15px 12px;
    }

    .left-panel {
        padding: 20px 12px;
    }

    .brand h2 {
        font-size: 24px;
    }

    .hero-content h1 {
        font-size: 32px;
    }

    .hero-content p {
        font-size: 13px;
    }

    .features {
        gap: 7px;
    }

    .feature-card {
        padding: 14px 6px;
    }

    .feature-card h4 {
        font-size: 10px;
    }

    .feature-card p {
        font-size: 9px;
    }

    .login-container {
        padding: 28px 20px;
    }

    .login-container h3 {
        font-size: 22px;
    }

    .home-btn {
        top: 12px;
        right: 12px;
    }
}
</style>
</head>

<body>

<a href="/DineFlow/index.html" class="home-btn">
    <i class="fas fa-home"></i> Home
</a>

<div class="main-container">

    <!-- Left information panel of DineFlow -->
    <section class="left-panel">

        <div class="brand">
            <img src="assets/Images/dine.jpg" alt="DineFlow Logo">
            <div>
                <h2>DineFlow</h2>
                <div class="tagline">Smart Restaurant Management</div>
            </div>
        </div>

        <div class="hero-content">
            <div class="welcome-badge">
                <i class="fas fa-utensils"></i>
                SMARTER RESTAURANT MANAGEMENT
            </div>

            <h1>Welcome Back to <span>DineFlow</span></h1>

            <p>
                Your restaurant management journey continues here.
                Sign in to manage operations, monitor performance,
                and make smarter business decisions with DineFlow.
            </p>

            <div class="features">

                <div class="feature-card">
                    <i class="fas fa-bolt"></i>
                    <h4>Fast & Reliable</h4>
                    <p>Manage restaurant operations efficiently.</p>
                </div>

                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h4>Real-Time Analytics</h4>
                    <p>Understand performance with useful insights.</p>
                </div>

                <div class="feature-card">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Secure & Trusted</h4>
                    <p>Access your account securely.</p>
                </div>

            </div>
        </div>

    </section>

    <!-- RIGHT LOGIN FORM -->
    <section class="right-panel">

        <div class="login-container">

            <div class="login-logo">
                <img src="assets/Images/dine.jpg" alt="DineFlow">
                <h2>DineFlow</h2>
            </div>

            <h3>Welcome Back!</h3>
            <p class="login-subtitle">
                Login to access your account
            </p>

            <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

            <form method="post">

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input
                        type="text"
                        name="username"
                        placeholder="Enter Username or Email"
                        autocomplete="username"
                        required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter Password"
                        autocomplete="current-password"
                        required>
                </div>

                <button type="submit">
                    Login <i class="fas fa-arrow-right"></i>
                </button>

            </form>

            <div class="login-footer">
                New User?
                <a href="register.php">Register Here</a>
            </div>

        </div>

    </section>

</div>

</body>
</html>
