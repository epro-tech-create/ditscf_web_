<?php
include '../config/db.php';

$message = "";

/* -------------------------------
   Handle Registration
-------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    /* -------------------------------
       Input Validation
    -------------------------------- */
    if (strlen($name) < 3 || !preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $message = "Invalid name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email.";
    } elseif (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[\W]/", $password)
    ) {
        $message = "Password must be at least 8 characters, contain an uppercase letter, a number, and a symbol.";
    } else {

        /* -------------------------------
           Check if Email Exists
        -------------------------------- */
        $check = $conn->prepare("SELECT id FROM admins WHERE email = ? LIMIT 1");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "This email is already registered.";
        } else {

            /* -------------------------------
               Hash Password Securely
            -------------------------------- */
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            /* -------------------------------
               Insert Admin
            -------------------------------- */
            $stmt = $conn->prepare(
                "INSERT INTO admins (name, email, password) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Admin registered successfully!');
                        window.location='admin_login.php';
                      </script>";
                exit();
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Registration | DITSCF</title>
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
}

body {
    font-family: 'Lato', sans-serif;
    background: linear-gradient(rgba(10,62,91,0.8), rgba(10,62,91,0.8)),
                url('../images/logo.jpg') center/cover no-repeat;
    min-height: 100vh;
}

.register-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.register-card {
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

.btn-register { background: var(--gold); border: none; font-weight: 600; padding: 12px; width: 100%; }
.btn-register:hover { background: var(--light-blue); color: #fff; }

.error-msg { color: red; text-align: center; margin-bottom: 15px; }

/* Password strength */
#passwordHelp { font-size: 0.9rem; text-align: left; margin-top: 5px; }
#passwordHelp span { display: block; }
#passwordHelp .valid { color: green; }
#passwordHelp .invalid { color: red; }
</style>
</head>

<body>
<div class="register-wrapper">
    <div class="register-card">

        <div class="text-center">
            <img src="../images/logo.jpg" class="logo" alt="DITSCF Logo">
            <h4>Admin Registration</h4>
        </div>

        <?php if (!empty($message)) : ?>
            <div class="error-msg"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" class="mt-4" autocomplete="off">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control"
                       placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="Enter your email" required>
            </div>

            <!-- PASSWORD WITH SHOW / HIDE -->
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password"
                           class="form-control"
                           placeholder="Enter password (min 8 chars, uppercase, number, symbol)"
                           required minlength="8">
                    <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                        <i class="fa fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
               
            <button type="submit" class="btn-register mb-2">Register</button>

            <div class="mt-2">
                Already have an account?
                <a href="admin_login.php" style="color: var(--navy); font-weight:600;">Login here</a>
            </div>
        </form>

    </div>
</div>

<!-- SHOW / HIDE PASSWORD SCRIPT -->
<script>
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
