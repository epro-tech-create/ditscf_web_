<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include '../config/db.php';

$message = "";

// Fetch current admin info
$adminId = $_SESSION['admin_id'];
$stmt = $conn->prepare("SELECT name, email FROM admins WHERE id = ?");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    }
    // Validate password if provided
    elseif (!empty($password) && !preg_match("/^(?=.*[A-Z])(?=.*\d)(?=.*\W).{8,}$/", $password)) {
        $message = "Password must be at least 8 characters, contain an uppercase letter, number, and symbol.";
    } else {
        // Update email
        $stmt = $conn->prepare("UPDATE admins SET email = ? WHERE id = ?");
        $stmt->bind_param("si", $email, $adminId);
        $stmt->execute();

        // Update password if provided
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashedPassword, $adminId);
            $stmt->execute();
        }

        $_SESSION['admin_name'] = $admin['name']; // keep name in session
        $message = "Profile updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Profile | DITSCF</title>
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
    background: var(--light);
    min-height: 100vh;
}

/* Form Card */
.profile-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

.profile-card {
    background: #fff;
    border-radius: 14px;
    width: 100%;
    max-width: 450px;
    padding: 35px 30px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.profile-card h4 {
    font-family: 'Montserrat', sans-serif;
    color: var(--navy);
    text-align: center;
    margin-bottom: 20px;
}

.form-label { font-weight: 600; color: var(--dark); }

.btn-update, .btn-dashboard {
    font-weight: 600;
    padding: 12px;
    width: 100%;
    border: none;
    border-radius: 6px;
}

.btn-update { background: var(--gold); }
.btn-update:hover { background: var(--light-blue); color: #fff; }

.btn-dashboard { background: var(--navy); color: #fff; margin-top: 15px; display: block; width: 100%; font-weight: 600; padding: 12px; border: none; border-radius: 6px; text-align: center;}
.btn-dashboard:hover { background: #062b40; color: var(--gold); }


.error-msg { color: red; text-align: center; margin-bottom: 15px; }
.success-msg { color: green; text-align: center; margin-bottom: 15px; }

/* Password show/hide */
.input-group-text { cursor: pointer; }
</style>
</head>

<body>

<div class="profile-wrapper">
    <div class="profile-card">
        <h4>Update Profile</h4>

        <?php if (!empty($message)) : ?>
            <div class="<?= strpos($message, 'success') !== false ? 'success-msg' : 'error-msg' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" 
                       value="<?= htmlspecialchars($admin['email']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">New Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" 
                           placeholder="Leave blank to keep current password">
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="fa fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
                <small class="text-muted">Min 8 characters, include uppercase, number & symbol.</small>
            </div>

            <button type="submit" class="btn-update">Update Profile</button>
        </form>

        <a href="admin_dashboard.php" class="btn-dashboard">Return to Dashboard</a>
    </div>
</div>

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
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
