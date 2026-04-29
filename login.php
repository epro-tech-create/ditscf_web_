<?php
session_start();
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Server-side email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } 
    // Server-side password validation: uppercase, lowercase, number, symbol
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password)) {
        $error = "Password must contain uppercase, lowercase, number, symbol and at least 6 characters.";
    } 
    else {
        $sql = "SELECT * FROM members WHERE email=? AND role=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['member_id'] = $row['id'];
                $_SESSION['full_name'] = $row['full_name'];
                $_SESSION['role'] = $row['role'];
                header("Location: home.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "No account found for this role.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --dark: #191919;
}

body {
    background: linear-gradient(rgba(10,62,91,0.9), rgba(10,62,91,0.9)),
                url('images/logo.jpg') center/cover no-repeat;
    font-family: 'Lato', sans-serif;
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
    max-width: 450px; 
    padding: 35px; 
    box-shadow: 0 12px 35px rgba(0,0,0,0.25);
}


.logo {
    width: 90px;
    margin-bottom: 10px;
}

h4, h5 {
    font-family: 'Montserrat', sans-serif;
    color: var(--navy);
    text-align: center;
}

.motto {
    text-align: center;
    color: var(--gold);
    font-size: 14px;
    margin-bottom: 25px;
    font-weight: 600;
}

.form-label {
    font-weight: 600;
    color: var(--dark);
}

.btn-login {
    background: var(--gold);
    border: none;
    font-weight: 600;
}

.btn-login:hover {
    background: #d1943f;
}

.btn-register {
    border: 2px solid var(--navy);
    color: var(--navy);
    font-weight: 600;
}

.btn-register:hover {
    background: var(--navy);
    color: #fff;
}

.error-msg {
    color: red;
    text-align: center;
    margin-bottom: 15px;
}

.input-group-text {
    cursor: pointer;
}

/* Password tooltip */
#passwordTooltip {
    font-size: 0.85rem;
    color: var(--navy);
    margin-top: 5px;
}

.password-weak { color: red; }
.password-medium { color: orange; }
.password-strong { color: green; }
</style>
</head>

<body>
<div class="login-wrapper">
    <div class="login-card">

        <div class="text-center">
            <img src="images/logo.jpg" class="logo" alt="DITSCF Logo">
            <h4>DITSCF</h4>
            <div class="motto">ONE FAMILY FOR GOSPEL</div>
            <h5>Member Login</h5>
        </div>

        <?php if(!empty($error)) { echo '<div class="error-msg">'.$error.'</div>'; } ?>

        <form method="POST" class="mt-4" id="loginForm">

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="student">Student</option>
                    <option value="associate">Associate</option>
                    <option value="missionary">Missionary</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required
                       pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                       title="Please enter a valid email address">
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{6,}"
                           title="Password must contain uppercase, lowercase, number, symbol and at least 6 characters"
                           onkeyup="checkPasswordStrength()">
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="fa fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
                <div id="passwordTooltip">Enter a strong password</div>
            </div>

            <button type="submit" class="btn btn-login w-100 mb-2">Log In</button>
            <a href="register.php" class="btn btn-register w-100">Not Registered? Sign Up</a>

        </form>

    </div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pass.type === "password") {
        pass.type = "text";
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        pass.type = "password";
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// Live password strength check
function checkPasswordStrength() {
    const pass = document.getElementById('password').value;
    const tooltip = document.getElementById('passwordTooltip');

    let strength = 0;
    if (pass.match(/[a-z]/)) strength++;
    if (pass.match(/[A-Z]/)) strength++;
    if (pass.match(/\d/)) strength++;
    if (pass.match(/[\W_]/)) strength++;
    if (pass.length >= 6) strength++;

    if (strength <= 2) {
        tooltip.textContent = "Weak password";
        tooltip.className = "password-weak";
    } else if (strength === 3 || strength === 4) {
        tooltip.textContent = "Medium password";
        tooltip.className = "password-medium";
    } else if (strength === 5) {
        tooltip.textContent = "Strong password";
        tooltip.className = "password-strong";
    } else {
        tooltip.textContent = "Enter a strong password";
        tooltip.className = "";
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
