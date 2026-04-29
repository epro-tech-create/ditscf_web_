<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include '../config/db.php';

$errors = [];
$success = "";

/* -------------------------------
   Handle Add Member
-------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $full_name     = trim($_POST['full_name'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $gender        = trim($_POST['gender'] ?? '');
    $course        = trim($_POST['course'] ?? '');
    $year_of_study = trim($_POST['year_of_study'] ?? '');
    $level         = trim($_POST['level'] ?? '');
    $study_status  = trim($_POST['study_status'] ?? '');
    $role          = trim($_POST['role'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $password      = $_POST['password'] ?? '';

    // Validation
    if (strlen($full_name) < 3 || !preg_match("/^[a-zA-Z\s]+$/", $full_name)) {
        $errors[] = "Full name must be at least 3 characters and only letters/spaces.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email address is required.";
    }

    // Strong password validation
    if (strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[\W]/", $password)) {
        $errors[] = "Password must be at least 8 characters, contain an uppercase letter, a number, and a special character.";
    }

    // Check duplicate email
    $check = $conn->prepare("SELECT id FROM members WHERE email = ? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $errors[] = "Email already exists.";
    }

    // Insert if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            INSERT INTO members 
            (full_name, phone, gender, course, year_of_study, level, study_status, role, email, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssssss",
            $full_name,
            $phone,
            $gender,
            $course,
            $year_of_study,
            $level,
            $study_status,
            $role,
            $email,
            $hashed_password
        );

        if ($stmt->execute()) {
            $success = "Member added successfully!";
        } else {
            $errors[] = "Database error. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Member | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --light: #efefef;
}

/* Base layout */
html, body { height: 100%; margin: 0; }
body { font-family: 'Lato', sans-serif; background: var(--light); display: flex; flex-direction: column; min-height: 100vh; }

/* Navbar */
.navbar { background: var(--navy) !important; z-index: 1100; }
.navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 700; }

/* Sidebar */
.sidebar { position: fixed; top: 0; left: 0; width: 260px; height: 100%; background: var(--navy); padding-top: 80px; overflow-y: auto; transform: translateX(-260px); transition: transform 0.3s ease; z-index: 1050; }
.sidebar.open { transform: translateX(0); }
.sidebar a { display: flex; align-items: center; gap: 10px; padding: 12px 22px; color: #fff; text-decoration: none; font-weight: 500; transition: background 0.2s, color 0.2s; }
.sidebar a:hover { background: rgba(255,255,255,0.15); color: var(--gold); }
.menu-header { color: var(--gold); font-weight: 700; margin-bottom: 10px; }
.submenu a { padding-left: 45px; font-size: 14px; }

/* Content */
.content { flex: 1; padding: 90px 30px 30px; transition: margin-left 0.3s ease; margin-left: 0; }
.content.shift { margin-left: 260px; }

/* Form Card */
.form-card { background: #fff; border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); padding: 30px; max-width: 700px; margin: 30px auto; }
.form-header { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 1.4rem; color: var(--navy); margin-bottom: 20px; text-align: center; }

/* Buttons */
.btn-primary { background: var(--gold); border: none; color: #000; }
.btn-primary:hover { background: #d4983f; }
.btn-secondary { border: none; }

/* Footer */
footer { background: var(--navy); color: #fff; text-align: center; padding: 15px; font-size: 14px; transition: margin-left 0.3s ease; }
footer.shift { margin-left: 260px; }

/* Password strength */
#passwordHelp { font-size: 0.9rem; }
#passwordHelp span { display: block; }
#passwordHelp .valid { color: green; }
#passwordHelp .invalid { color: red; }

/* Responsive */
@media (max-width: 768px) {
    .content.shift, footer.shift { margin-left: 0; }
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="menu-header px-3">ADMIN MENU</div>
  <a href="admin_dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>
  <a href="#membersSubmenu" data-bs-toggle="collapse"><i class="bi bi-people-fill"></i> Manage Members <i class="bi bi-caret-down-fill ms-auto"></i></a>
  <div class="collapse submenu" id="membersSubmenu">
    <a href="manage_members.php">View Members</a>
    <a href="add_member.php">Add Member</a>
  </div>
  <a href="#servicesSubmenu" data-bs-toggle="collapse"><i class="bi bi-gear-fill"></i> Manage Services <i class="bi bi-caret-down-fill ms-auto"></i></a>
  <div class="collapse submenu" id="servicesSubmenu">
    <a href="manage_services.php">View Services</a>
    <a href="view_selected_services.php">View selected Services</a>
  </div>
  <a href="manage_events.php"><i class="bi bi-calendar-event-fill"></i> Manage Events</a>
  <a href="manage_attendance.php"><i class="bi bi-calendar-check-fill"></i> Manage Attendance</a>
  <a href="add_contribution.php"><i class="bi bi-cash-stack"></i> Add Contribution</a>
  <a href="manage_announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
  <a href="report.php"><i class="bi bi-bar-chart-fill"></i> Reports</a>
  <a href="admin_logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-dark fixed-top">
  <div class="container-fluid">
    <button class="btn btn-outline-light" id="toggleSidebar">
      <i class="bi bi-list"></i>
    </button>
    <span class="navbar-brand ms-3">DITSCF Admin Dashboard</span>
    <span class="text-white ms-auto">
      Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?>
    </span>
  </div>
</nav>

<!-- Main Content -->
<main class="content" id="content">
    <div class="container-fluid">
        <div class="form-card">
            <div class="form-header">Add New Member</div>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name </label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Course</label>
                        <select name="course" class="form-select" required>
                            <option value="">Select Course</option>
                            <option>Computer Engineering</option>
                            <option>Information Technology</option>
                            <option>Renewable and Electrical Engineering </option>
                            <option>Biomedical Engineering</option>
                            <option>Electrical Engineering</option>
                            <option>Civil Engineering</option>
                            <option>Mechanical Engineering</option>
                            <option>Mining Engineering</option>
                            <option>Oil and Gas Engineering</option>
                            <option>Communication System Technology</option>
                            <option>Multmedia and Film Technology</option>
                            <option>Laboratory Science</option>
                            <option>Food Science Technology</option>
                            <option>Telecommunication Engineering</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Year of Study</label>
                        <select name="year_of_study" class="form-select" required>
                            <option value="">Select Year</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Level</label>
                        <select name="level" class="form-select" required>
                            <option value="">Select Level</option>
                            <option value="Diploma">Diploma</option>
                            <option value="Bachelor">Bachelor</option>
                            <option value="Masters">Masters</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Study Status</label>
                        <select name="study_status" class="form-select">
                            <option value="">Select Status</option>
                            <option value="Continuing">Continuing</option>
                            <option value="Postponed">Postponed</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Add Member As</label>
                        <select name="role" class="form-select" required>
                            <option value="student">Student</option>
                            <option value="associate">Associate</option>
                            <option value="missionary">Missionary</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email </label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password </label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="At least 8 chars, uppercase, number, symbol" required>
                            <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                                <i class="fa fa-eye" id="eyeIcon"></i>
                            </span>
                        </div>


                <div class="mt-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Add Member</button>
                    <a href="manage_members.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<!-- Footer -->
<footer id="footer">
    &copy; <?= date('Y') ?> <strong>DITSC </strong> | ONE FAMILY FOR GOSPEL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar toggle
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('content');
const footer = document.getElementById('footer');
toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    content.classList.toggle('shift');
    footer.classList.toggle('shift');
});

// Show/hide password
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
</body>
</html>
