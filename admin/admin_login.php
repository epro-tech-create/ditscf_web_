<?php
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_secure' => isset($_SERVER['HTTPS']),
    'cookie_samesite' => 'Strict'
]);

include '../config/db.php';

$error = "";

/* -------------------------------
   Brute Force Protection
-------------------------------- */
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if ($_SESSION['login_attempts'] >= 5) {
    $error = "Too many failed login attempts. Please try again later.";
}

/* -------------------------------
   Handle Login
-------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Input Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email or password.";
    } elseif (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[\W]/", $password)
    ) {
        $error = "Password must be at least 8 characters, contain an uppercase letter, a number, and a symbol.";
    } else {
        // Secure Query
        $stmt = $conn->prepare("SELECT id, name, password FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['login_attempts'] = 0;
                header("Location: admin_dashboard.php");
                exit();
            }
        }

        // Failed login
        $_SESSION['login_attempts']++;
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --light-blue: #92d8ff;
    --dark: #191919;
    --light: #efefef;
}

body {
    font-family: 'Lato', sans-serif;
    background: linear-gradient(rgba(10,62,91,0.8), rgba(10,62,91,0.8)),
                url('../images/logo.jpg') center/cover no-repeat;
    min-height: 100vh;
}

.login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-card {
    background: #fff;
    border-radius: 14px;
    width: 100%;
    max-width: 420px;
    padding: 40px 35px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.25);
    text-align: center;
}

.logo { width: 90px; margin-bottom: 10px; }
h4, h5 { font-family: 'Montserrat', sans-serif; color: var(--navy); text-align: center; }
.motto { text-align: center; color: var(--gold); font-size: 14px; margin-bottom: 25px; font-weight: 600; }
.form-label { font-weight: 600; color: var(--dark); }

.btn-login { background: var(--gold); border: none; font-weight: 600; padding: 12px; }
.btn-login:hover { background: var(--light-blue); color: #fff; }

.error-msg { color: red; text-align: center; margin-bottom: 15px; }

/* Password strength */
#passwordHelp { font-size: 0.9rem; text-align: left; margin-top: 5px; }
#passwordHelp span { display: block; }
#passwordHelp .valid { color: green; }
#passwordHelp .invalid { color: red; }
</style>
</head>

<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="text-center">
            <img src="../images/logo.jpg" class="logo" alt="DITSCF Logo">
            <div class="motto">ONE FAMILY FOR GOSPEL</div>
            <h4>Admin Login</h4>
        </div>

        <?php if (!empty($error)) : ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="mt-4" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                        minlength="8"
                    >
                    <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                        <i class="fa fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>
            <button type="submit" class="btn btn-login w-100 mb-2">Log In</button>

            <a href="admin_register.php"
               class="btn w-100 mt-2"
               style="border:2px solid var(--navy); color: var(--navy); font-weight:600;">
                Not Registered? Sign Up
            </a>
        </form>
    </div>
</div>

<script>
// Toggle password show/hide
function togglePassword() {
    const pwd = document.getElementById("password");
    const eye = document.getElementById("eyeIcon");
    if (pwd.type === "password") {
        pwd.type = "text";
        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");
    } else {
        pwd.type = "password";
        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}

// Live password strength checker
const passwordInput = document.getElementById("password");
passwordInput.addEventListener("input", () => {
    const val = passwordInput.value;
    document.getElementById("length").className = val.length >= 8 ? "valid" : "invalid";
    document.getElementById("uppercase").className = /[A-Z]/.test(val) ? "valid" : "invalid";
    document.getElementById("number").className = /[0-9]/.test(val) ? "valid" : "invalid";
    document.getElementById("symbol").className = /[\W]/.test(val) ? "valid" : "invalid";
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
