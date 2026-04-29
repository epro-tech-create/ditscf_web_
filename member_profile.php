<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}
include 'config/db.php';

$member_id = $_SESSION['member_id'];
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validation for password (if not empty)
    if (!empty($password) && !preg_match("/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W]).{8,}$/", $password)) {
        $msg = "<div class='alert alert-danger'>Password must be at least 8 characters with uppercase, number, and symbol.</div>";
    } else {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE members SET email=?, password=? WHERE id=?");
            $stmt->bind_param("ssi", $email, $hashed_password, $member_id);
        } else {
            $stmt = $conn->prepare("UPDATE members SET email=? WHERE id=?");
            $stmt->bind_param("si", $email, $member_id);
        }

        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success'>Profile updated successfully!</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error updating profile.</div>";
        }
        $stmt->close();
    }
}

// Fetch current member data
$member = $conn->query("SELECT email FROM members WHERE id=$member_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Member Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap & FontAwesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --light: #efefef;
}
body {
    font-family: 'Lato', sans-serif;
    background: var(--light);
    padding-top: 60px;
}
.container {
    max-width: 500px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}
h2 { color: var(--navy); text-align:center; margin-bottom: 20px; }

/* Buttons */
.btn-custom {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 6px;
    border: none;
    font-weight: 600;
    text-align: center;
    text-decoration: none; /* remove underline */
    transition: background 0.3s ease, color 0.3s ease;
}
.btn-update {
    background: var(--navy);
    color: #fff;
}
.btn-update:hover {
    background: #062b40;
    color: var(--gold);
}
.btn-dashboard {
    background: var(--gold);
    color: #fff;
}
.btn-dashboard:hover {
    background: var(--light);
    color: var(--navy);
}

.input-group-text {
    cursor: pointer;
}
</style>
</head>
<body>

<div class="container">
    <h2>Update Profile</h2>

    <?= $msg ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" 
                   value="<?= htmlspecialchars($member['email']) ?>" required>
        </div>

        <div class="mb-3">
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

        <button type="submit" class="btn-custom btn-update">Update Profile</button>
    </form>

    <a href="home.php" class="btn-custom btn-dashboard">Return to Home</a>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pass.type === "password") {
        pass.type = "text";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        pass.type = "password";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

</body>
</html>
