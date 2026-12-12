
<?php
$message = '';
$messageType = '';

if (isset($_GET['error'])) {
    $errors = [
        'PasswordsDoNotMatch' => 'Passwords do not match.',
        'UsernameOrEmailExists' => 'Username or email already exists.',
        'RegistrationFailed' => 'Registration failed. Please try again.'
    ];

    $message = $errors[$_GET['error']] ?? '';
    $messageType = 'error';
}

if (isset($_GET['success']) &&
    $_GET['success'] === 'RegistrationComplete') {
    $message = 'Registration successful! Please login.';
    $messageType = 'success';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account | DineFlow</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    margin: 0;
    padding: 20px 4%;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;

    background:
        linear-gradient(rgba(3, 12, 25, 0.40), rgba(3, 12, 25, 0.40)),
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
    border: none;
    box-shadow: none;
    overflow: hidden;
}

/* LEFT IMAGE PANEL */

.left-panel {
    display: flex;
    flex-direction: column;
    justify-content: space-evenly;
    padding: 25px 40px;
    min-height: 0;
    background: transparent;
}

.brand-logo,
.hero-content,
.features {
    position: relative;
    z-index: 1;
}

.brand-logo {
    display: flex;
    align-items: center;
    gap: 13px;
}

.brand-logo img {
    width: 54px;
    height: 54px;
    object-fit: cover;
    border-radius: 12px;
}

.brand-logo h2 {
    font-size: 31px;
    color: #fff;
    font-weight: 600;
}

.brand-logo span {
    color: #22d3ee;
}

.brand-tagline {
    color: #cbd5e1;
    font-size: 12px;
    margin-left: 68px;
    margin-top: -8px;
}

.hero-content {
    max-width: 520px;
    margin-top: auto;
    margin-bottom: 65px;
}

.hero-content .tag {
    display: inline-block;
    color: #38bdf8;
    background: rgba(14,165,233,.13);
    border: 1px solid rgba(56,189,248,.3);
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 11px;
    letter-spacing: 1px;
    margin-bottom: 25px;
}

.hero-content h1 {
    font-size: clamp(38px, 4vw, 57px);
    line-height: 1.2;
    font-weight: 600;
    color: #fff;
    margin-bottom: 24px;
}

.hero-content h1 span {
    color: #22d3ee;
}

.hero-content p {
    max-width: 390px;
    color: #d1d5db;
    font-size: 15px;
    line-height: 1.9;
}

/* FEATURE CARDS */

.features {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}

.feature-card {
    background: rgba(15,35,65,.67);
    border: 1px solid rgba(125,211,252,.20);
    backdrop-filter: blur(10px);
    border-radius: 14px;
    padding: 20px 12px;
    text-align: center;
}

.feature-card i {
    font-size: 25px;
    color: #22d3ee;
    margin-bottom: 12px;
}

.feature-card p {
    font-size: 12px;
    line-height: 1.6;
    color: #f1f5f9;
}

/* RIGHT FORM PANEL */
.right-panel {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px;
    background: transparent;
    min-height: 0;
    position: relative;
}

.home-btn {
    position: absolute;
    top: 30px;
    right: 25px;
    color: #ffffff;
    text-decoration: none;
    background: rgba(5, 20, 40, 0.65);
    border: 1px solid rgba(255,255,255,0.45);
    padding: 9px 18px;
    border-radius: 30px;
    font-size: 12px;
    transition: 0.3s;
    z-index: 100;
}

.home-btn:hover {
    color: #22d3ee;
    border-color: #22d3ee;
}

.register-card {
    width: 100%;
    max-width: 490px;
    padding: 25px 30px;
    box-sizing: border-box;
    background: rgba(3, 17, 38, 0.95);
    backdrop-filter: blur(16px);
}

.form-logo {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 13px;
    margin-bottom: 24px;
}

.form-logo img {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 12px;
    border: 1px solid #0891b2;
}

.form-logo h2 {
    font-size: 31px;
    color: white;
}

.form-logo span {
    color: #22d3ee;
}

.form-heading {
    text-align: center;
    margin-bottom: 26px;
}

.form-heading h1 {
    font-size: 27px;
    color: #f8fafc;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-heading p {
    font-size: 12px;
    color: #94a3b8;
}

/* MESSAGE */

.message {
    padding: 11px 13px;
    border-radius: 8px;
    font-size: 12px;
    margin-bottom: 18px;
}

.message.error {
    color: #fca5a5;
    background: rgba(248,113,113,.12);
    border: 1px solid rgba(248,113,113,.25);
}

.message.success {
    color: #86efac;
    background: rgba(74,222,128,.10);
    border: 1px solid rgba(74,222,128,.25);
}

/* INPUTS */

.form-group {
    margin-bottom: 16px;
}

.form-group label {
    display: block;
    font-size: 12px;
    color: #cbd5e1;
    margin-bottom: 7px;
}

.input-box {
    position: relative;
}

.input-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
}

.input-box input {
    width: 100%;
    padding: 13px 45px;
    border: 1px solid #315477;
    border-radius: 10px;
    background: rgba(2,12,29,.85);
    color: #f8fafc;
    font-size: 12px;
    outline: none;
    transition: .25s;
}

.input-box input::placeholder {
    color: #8196b1;
}

.input-box input:focus {
    border-color: #22d3ee;
    box-shadow: 0 0 0 3px rgba(34,211,238,.10);
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    cursor: pointer;
}

/* STRENGTH */

.strength-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 9px;
    font-size: 10px;
    color: #94a3b8;
}

.strength-track {
    height: 5px;
    background: #1e3a5f;
    border-radius: 20px;
    overflow: hidden;
    margin-top: 7px;
}

.strength-fill {
    width: 0;
    height: 100%;
    background: #ef4444;
    transition: .25s;
}

/* BUTTON */

.register-btn {
    width: 100%;
    padding: 14px;
    margin-top: 10px;
    border: none;
    border-radius: 30px;
    background: linear-gradient(100deg,#22d3ee,#0ea5e9);
    color: #020617;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: .3s;
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(34,211,238,.25);
}

.login-link {
    text-align: center;
    margin-top: 23px;
    font-size: 12px;
    color: #94a3b8;
}

.login-link a {
    color: #22d3ee;
    font-weight: 600;
    text-decoration: none;
    margin-left: 5px;
}

.login-link a:hover {
    text-decoration: underline;
}

/* Allow the full registration card to remain visible after success */
body.success-state {
    height: auto;
    min-height: 100vh;
    overflow-y: auto;
    align-items: flex-start;
}

body.success-state .main-container {
    height: auto;
    min-height: 100vh;
    overflow: visible;
}

body.success-state .right-panel {
    padding-top: 75px;
    padding-bottom: 30px;
}

/* RESPONSIVE */

/* Tablet and mobile responsive layout */
@media (max-width: 800px) {
    body {
        height: auto;
        min-height: 100vh;
        justify-content: center;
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
        overflow: visible;
    }

    .left-panel {
        min-height: 380px;
        padding: 25px 20px;
        gap: 20px;
    }

    .right-panel {
        padding: 15px 10px 30px;
    }

    .register-card {
        width: 100%;
        max-width: 500px;
        padding: 28px 22px;
    }

    .home-btn {
        top: 12px;
        right: 12px;
    }
}

/* Small mobile screens */
@media (max-width: 480px) {
    body {
        padding: 15px 12px;
    }

    .left-panel {
        min-height: 350px;
        padding: 20px 12px;
    }

    .features {
        gap: 7px;
    }

    .feature-card {
        padding: 14px 6px;
    }

    .feature-card p {
        font-size: 10px;
    }

    .register-card {
        padding: 23px 17px;
    }

    .form-logo h2 {
        font-size: 25px;
    }
}

</style>
</head>

<body class="<?= $messageType === 'success' ? 'success-state' : '' ?>">

<div class="main-container">

    <!-- LEFT IMAGE AND BRANDING -->

    <section class="left-panel">

        <div>
            <div class="brand-logo">
                <img src="assets/Images/dine.jpg" alt="DineFlow">
                <h2>Dine<span>Flow</span></h2>
            </div>
            <div class="brand-tagline">
                Smart Restaurant Management
            </div>
        </div>

        <div class="hero-content">
            <span class="tag">SMART RESTAURANT MANAGEMENT</span>

            <h1>
                Bring your restaurant operations
                <span>together.</span>
            </h1>

            <p>
                Manage orders, tables and staff with ease.
                Make smarter decisions and bring your
                restaurant operations into one place.
            </p>
        </div>

        <div class="features">

            <div class="feature-card">
                <i class="fa-solid fa-bolt"></i>
                <p>Fast &<br>Reliable</p>
            </div>

            <div class="feature-card">
                <i class="fa-solid fa-chart-column"></i>
                <p>Real-Time<br>Analytics</p>
            </div>

            <div class="feature-card">
                <i class="fa-solid fa-shield-halved"></i>
                <p>Secure &<br>Trusted</p>
            </div>

        </div>

    </section>

    <!-- RIGHT REGISTRATION FORM -->

    <section class="right-panel">

        <a href="index.html" class="home-btn">
            <i class="fa-solid fa-house"></i> Home
        </a>

        <div class="register-card">

            <div class="form-logo">
                <img src="assets/Images/dine.jpg" alt="DineFlow">
                <h2>Dine<span>Flow</span></h2>
            </div>

            <div class="form-heading">
                <h1>Create Your Account</h1>
                <p>Join us and start managing your restaurant better.</p>
            </div>

            <?php if ($message): ?>
                <div class="message <?= $messageType ?>">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="register_process.php" method="POST"
                  id="registerForm">

                <div class="form-group">
                    <label>Username</label>
                    <div class="input-box">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="username"
                               placeholder="Enter username"
                               maxlength="100" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-box">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email"
                               placeholder="Enter email address"
                               maxlength="150" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password"
                               id="password"
                               placeholder="Create password"
                               required>
                        <i class="fa-solid fa-eye toggle-password"
                           onclick="togglePassword('password', this)"></i>
                    </div>

                    <div class="strength-row">
                        <span>Password Strength</span>
                        <span id="strengthText">Not entered</span>
                    </div>

                    <div class="strength-track">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password"
                               name="confirm_password"
                               id="confirmPassword"
                               placeholder="Confirm password"
                               required>
                        <i class="fa-solid fa-eye toggle-password"
                           onclick="togglePassword('confirmPassword', this)"></i>
                    </div>
                </div>

                <button type="submit" class="register-btn">
                    <i class="fa-solid fa-user-plus"></i>
                    &nbsp; Create Account
                </button>

                <p class="login-link">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

            </form>

        </div>

    </section>

</div>

<script>
function togglePassword(id, icon) {
    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

const passwordInput = document.getElementById('password');
const strengthFill = document.getElementById('strengthFill');
const strengthText = document.getElementById('strengthText');

passwordInput.addEventListener('input', function () {
    const value = this.value;
    let score = 0;

    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    const labels = [
        'Very Weak',
        'Weak',
        'Fair',
        'Good',
        'Strong',
        'Very Strong'
    ];

    const colors = [
        '#ef4444',
        '#ef4444',
        '#f97316',
        '#eab308',
        '#22c55e',
        '#22c55e'
    ];

    strengthFill.style.width = (score * 20) + '%';
    strengthFill.style.background = colors[score];
    strengthText.textContent = value ? labels[score] : 'Not entered';
    strengthText.style.color = value ? colors[score] : '#94a3b8';
});

document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = passwordInput.value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match.');
    }
});
</script>

</body>
</html>
