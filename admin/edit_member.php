<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include '../config/db.php';

$errors = [];

if (!isset($_GET['id'])) {
    header("Location: manage_members.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing member data
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();
$stmt->close();

if (!$member) {
    header("Location: manage_members.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name     = trim($_POST['full_name']);
    $phone         = trim($_POST['phone']);
    $gender        = trim($_POST['gender']);
    $course        = trim($_POST['course']);
    $year_of_study = trim($_POST['year_of_study']);
    $level         = trim($_POST['level']);
    $study_status  = trim($_POST['study_status']);
    $role          = trim($_POST['role']);
    $email         = trim($_POST['email']);
    $password      = $_POST['password'];

    // Validation
    if ($full_name === '') $errors[] = "Full name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email address is required.";
    if ($password && strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    // Check duplicate email (exclude current member)
    $check = $conn->prepare("SELECT id FROM members WHERE email = ? AND id != ?");
    $check->bind_param("si", $email, $id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) $errors[] = "Email already exists.";

    if (empty($errors)) {
        if ($password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("
                UPDATE members 
                SET full_name=?, phone=?, gender=?, course=?, year_of_study=?, level=?, study_status=?, role=?, email=?, password=? 
                WHERE id=?
            ");
            $stmt->bind_param(
                "ssssssssssi",
                $full_name,
                $phone,
                $gender,
                $course,
                $year_of_study,
                $level,
                $study_status,
                $role,
                $email,
                $hashed_password,
                $id
            );
        } else {
            $stmt = $conn->prepare("
                UPDATE members 
                SET full_name=?, phone=?, gender=?, course=?, year_of_study=?, level=?, study_status=?, role=?, email=? 
                WHERE id=?
            ");
            $stmt->bind_param(
                "sssssssssi",
                $full_name,
                $phone,
                $gender,
                $course,
                $year_of_study,
                $level,
                $study_status,
                $role,
                $email,
                $id
            );
        }

        if ($stmt->execute()) {
            header("Location: manage_members.php?msg=Member updated successfully");
            exit();
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Member | DITSCF</title>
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

html, body {height:100%; margin:0;}
body {font-family: 'Lato', sans-serif; background: var(--light); display:flex; flex-direction:column; min-height:100vh;}

.navbar {background: var(--navy) !important; z-index:1100;}
.navbar-brand {font-family:'Montserrat',sans-serif;font-weight:700;}

.sidebar {position:fixed; top:0; left:0; width:260px; height:100%; background: var(--navy); padding-top:80px; overflow-y:auto; transform:translateX(-260px); transition: transform 0.3s ease; z-index:1050;}
.sidebar.open {transform:translateX(0);}
.sidebar a {display:flex; align-items:center; gap:10px; padding:12px 22px; color:#fff; text-decoration:none; font-weight:500; transition: background 0.2s,color 0.2s;}
.sidebar a:hover {background: rgba(255,255,255,0.15); color: var(--gold);}
.menu-header {color: var(--gold); font-weight:700; margin-bottom:10px;}
.submenu a {padding-left:45px; font-size:14px;}

.content {flex:1; padding:90px 30px 30px; transition: margin-left 0.3s ease; margin-left:0;}
.content.shift {margin-left:260px;}

.form-card {background:#fff; border-radius:12px; box-shadow:0 6px 16px rgba(0,0,0,0.08); padding:30px; max-width:700px; margin:30px auto;}
.form-header {font-family:'Montserrat',sans-serif; font-weight:700; font-size:1.4rem; color: var(--navy); margin-bottom:20px; text-align:center;}

.form-label {font-weight:600; color: var(--navy);}
.form-control, .form-select {border:1px solid #ced4da; border-radius:4px; padding:10px 12px; font-size:0.95rem;}
input:invalid {box-shadow:none;}

.password-wrapper {position:relative;}
#togglePassword {position:absolute; top:50%; right:10px; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#666;}
#passwordMessage {font-size:0.85rem; margin-top:5px;}
.password-weak {color:red;}
.password-medium {color:orange;}
.password-strong {color:green;}

.btn-primary {background: var(--gold); border:none; color:#000;}
.btn-primary:hover {background:#d4983f;}
.btn-secondary {border:none;}

footer {background: var(--navy); color:#fff; text-align:center; padding:15px; font-size:14px; transition: margin-left 0.3s ease;}
footer.shift {margin-left:260px;}

@media (max-width:768px){.content.shift, footer.shift{margin-left:0;}}
</style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
<div class="menu-header">ADMIN MENU</div>
<a href="admin_dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>

<a href="#membersSubmenu" data-bs-toggle="collapse"><i class="bi bi-people-fill"></i> Manage Members<i class="bi bi-caret-down-fill ms-auto"></i></a>
<div class="collapse submenu show" id="membersSubmenu">
<a href="manage_members.php">View Members</a>
<a href="add_member.php">Add Member</a>
</div>

<a href="#servicesSubmenu" data-bs-toggle="collapse"><i class="bi bi-gear-fill"></i> Manage Services<i class="bi bi-caret-down-fill ms-auto"></i></a>
<div class="collapse submenu" id="servicesSubmenu">
<a href="manage_services.php">View Services</a>
<a href="view_selected_services.php">View selected Services</a>
</div>

<a href="manage_events.php"><i class="bi bi-calendar-event-fill"></i> Manage Events </a>
<a href="manage_attendance.php"><i class="bi bi-calendar-check-fill"></i> Manage Attendance</a>
<a href="add_contribution.php"><i class="bi bi-cash-stack"></i> Add Contribution</a>
<a href="manage_announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
<a href="report.php"><i class="bi bi-bar-chart-fill"></i> Reports</a>
<a href="admin_logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<!-- Navbar -->
<nav class="navbar navbar-dark fixed-top">
<div class="container-fluid">
<button class="btn btn-outline-light" id="toggleSidebar"><i class="bi bi-list"></i></button>
<span class="navbar-brand ms-3">DITSCF Admin Dashboard</span>
<span class="text-white ms-auto">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
</div>
</nav>

<!-- Main Content -->
<main class="content" id="content">
<div class="container-fluid">
<div class="form-card">
<div class="form-header">Edit Member</div>

<?php if ($errors): ?>
<div class="alert alert-danger">
<ul class="mb-0">
<?php foreach($errors as $err): ?>
<li><?= htmlspecialchars($err) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="POST" novalidate>
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Full Name</label>
<input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($member['full_name']) ?>" required>
</div>

<div class="col-md-6">
<label class="form-label">Phone</label>
<input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($member['phone']) ?>" required>
</div>

<div class="col-md-6">
<label class="form-label">Gender</label>
<select name="gender" class="form-select" required>
<option value="">Select Gender</option>
<option value="Male" <?= $member['gender']=='Male'?'selected':'' ?>>Male</option>
<option value="Female" <?= $member['gender']=='Female'?'selected':'' ?>>Female</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Course</label>
<select name="course" class="form-select" required>
<option value="">Select Course</option>
<?php
$courses = [
'Computer Engineering','Information Technology','Renewable and Electrical Engineering','Biomedical Engineering',
'Electrical Engineering','Civil Engineering','Mechanical Engineering','Mining Engineering','Oil and Gas Engineering',
'Communication System Technology','Multmedia and Film Technology','Laboratory Science','Food Science Technology','Telecommunication Engineering'
];
foreach($courses as $c){
    $sel = $member['course']==$c?'selected':'';
    echo "<option $sel>$c</option>";
}
?>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Year of Study</label>
<select name="year_of_study" class="form-select" required>
<option value="">Select Year</option>
<option value="1st Year" <?= $member['year_of_study']=='1st Year'?'selected':'' ?>>1st Year</option>
<option value="2nd Year" <?= $member['year_of_study']=='2nd Year'?'selected':'' ?>>2nd Year</option>
<option value="3rd Year" <?= $member['year_of_study']=='3rd Year'?'selected':'' ?>>3rd Year</option>
<option value="4th Year" <?= $member['year_of_study']=='4th Year'?'selected':'' ?>>4th Year</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Level</label>
<select name="level" class="form-select" required>
<option value="">Select Level</option>
<option value="Diploma" <?= $member['level']=='Diploma'?'selected':'' ?>>Diploma</option>
<option value="Bachelor" <?= $member['level']=='Bachelor'?'selected':'' ?>>Bachelor</option>
<option value="Masters" <?= $member['level']=='Masters'?'selected':'' ?>>Masters</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Study Status</label>
<select name="study_status" class="form-select" required>
<option value="">Select Status</option>
<option value="Continuing" <?= $member['study_status']=='Continuing'?'selected':'' ?>>Continuing</option>
<option value="Postponed" <?= $member['study_status']=='Postponed'?'selected':'' ?>>Postponed</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Role</label>
<select name="role" class="form-select" required>
<option value="student" <?= $member['role']=='student'?'selected':'' ?>>Student</option>
<option value="associate" <?= $member['role']=='associate'?'selected':'' ?>>Associate</option>
<option value="missionary" <?= $member['role']=='missionary'?'selected':'' ?>>Missionary</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" value="<?= htmlspecialchars($member['email']) ?>" required>
</div>

<div class="col-md-6 password-wrapper">
<label class="form-label">Password (leave blank to keep current)</label>
<input type="password" name="password" id="password" class="form-control" placeholder="Enter new password if changing">
<span id="togglePassword" class="input-group-text"><i class="fa fa-eye"></i></span>
<div id="passwordMessage">Enter a strong password</div>
</div>
</div>

<div class="mt-4 d-flex justify-content-between">
<button type="submit" class="btn btn-primary">Update Member</button>
<a href="manage_members.php" class="btn btn-secondary">Cancel</a>
</div>
</form>
</div>
</div>
</main>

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

// Show/Hide password
const togglePasswordBtn = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');
const passwordMessage = document.getElementById('passwordMessage');

togglePasswordBtn.addEventListener('click', function() {
    const icon = togglePasswordBtn.querySelector('i');
    if(passwordInput.type === 'password'){
        passwordInput.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});

// Live password strength
passwordInput.addEventListener('input', function() {
    const val = passwordInput.value;
    let strength = 0;
    if(val.match(/[a-z]/)) strength++;
    if(val.match(/[A-Z]/)) strength++;
    if(val.match(/\d/)) strength++;
    if(val.match(/[\W_]/)) strength++;
    if(val.length >= 6) strength++;

    if(strength <= 2){
        passwordMessage.textContent = "Weak password";
        passwordMessage.className = "password-weak";
    } else if(strength === 3 || strength === 4){
        passwordMessage.textContent = "Medium password";
        passwordMessage.className = "password-medium";
    } else if(strength === 5){
        passwordMessage.textContent = "Strong password";
        passwordMessage.className = "password-strong";
    } else {
        passwordMessage.textContent = "Enter a strong password";
        passwordMessage.className = "";
    }
});
</script>
</body>
</html>
