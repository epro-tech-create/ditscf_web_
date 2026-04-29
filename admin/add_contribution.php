<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

$successMessage = '';
$errorMessage = '';

// Get members for dropdown
$members = $conn->query("SELECT id, full_name FROM members ORDER BY full_name ASC");

// Handle form submission
if (isset($_POST['submit'])) {
    $amount = floatval($_POST['amount']);
    $date = $_POST['date'];
    $addNewMember = isset($_POST['add_new_member']) && $_POST['add_new_member'] === 'yes';

    if ($addNewMember) {
        $new_member_name = trim($_POST['new_member_name']);
        $new_member_phone = trim($_POST['new_member_phone']);
        $new_member_course = $_POST['new_member_course'] ?? '';
        $new_member_gender = $_POST['new_member_gender'] ?? '';
        $new_member_year = $_POST['new_member_year'] ?? '';
        $new_member_level = $_POST['new_member_level'] ?? '';
        $new_member_status = $_POST['new_member_status'] ?? '';

        if (empty($new_member_name)) {
            $errorMessage = "Please enter the new member's full name.";
        } elseif (empty($new_member_phone)) {
            $errorMessage = "Please enter the new member's phone number.";
        } else {
            $stmt = $conn->prepare("INSERT INTO members (full_name, phone, course, gender, year_of_study, level, study_status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $new_member_name, $new_member_phone, $new_member_course, $new_member_gender, $new_member_year, $new_member_level, $new_member_status);

            if ($stmt->execute()) {
                $member_id = $stmt->insert_id;
                $stmt->close();
            } else {
                $errorMessage = "Failed to add new member.";
            }
        }
    } else {
        $member_id = $_POST['member_id'] ?? null;
        if (empty($member_id)) {
            $errorMessage = "Please select a member or add a new one.";
        }
    }

    // Insert contribution if no error
    if (empty($errorMessage)) {
        $stmt = $conn->prepare("INSERT INTO contributions (member_id, amount, date) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $member_id, $amount, $date);

        if ($stmt->execute()) {
            $successMessage = "Contribution added successfully!";
        } else {
            $errorMessage = "Failed to add contribution: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Contribution | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --light: #efefef;
}

html, body {
    height: 100%;
    margin: 0;
    font-family: 'Lato', sans-serif;
    background: var(--light);
    display: flex;
    flex-direction: column;
}

/* Sidebar */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100%;
    background: var(--navy);
    padding-top: 80px;
    overflow-y: auto;
    transform: translateX(-260px);
    transition: transform 0.3s ease;
    z-index: 1050;
}
.sidebar.open { transform: translateX(0); }
.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 22px;
    color: #fff;
    text-decoration: none;
    font-weight: 500;
}
.sidebar a.active { color: var(--gold); font-weight: 600; }
.sidebar a:hover { background: rgba(255,255,255,0.12); color: var(--gold); }
.menu-header { color: var(--gold); font-weight: 700; margin-bottom: 10px; }
.submenu a { padding-left: 45px; font-size: 14px; }

/* Navbar */
.navbar { background: var(--navy) !important; z-index: 1100; }
.navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 700; }

/* Content */
.content {
    flex: 1;
    padding: 90px 30px 30px;
    transition: margin-left 0.3s ease;
    margin-left: 0;
}
.content.shift { margin-left: 260px; }

/* Card */
.card {
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    background: #fff;
    margin-bottom: 30px;
}
.card-header { background: var(--navy); color: #fff; font-weight: 600; }

/* Buttons */
.btn-primary { background: var(--gold); border: none; color: #000; }
.btn-primary:hover { background: #d4983f; }

/* Footer */
footer {
    background: var(--navy);
    color: #fff;
    text-align: center;
    padding: 15px;
    font-size: 14px;
    transition: margin-left 0.3s;
}
footer.shift { margin-left: 260px; }

/* Responsive */
@media (max-width: 768px) { .content.shift, footer.shift { margin-left: 0; } }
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
    <a href="add_contribution.php" class="#"><i class="bi bi-cash-stack"></i> Add Contribution</a>
    <a href="manage_announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
    <a href="report.php"><i class="bi bi-bar-chart-fill"></i> Reports</a>
    <a href="admin_logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Navbar -->
<nav class="navbar navbar-dark fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-light" id="toggleSidebar"><i class="bi bi-list"></i></button>
        <span class="navbar-brand ms-3">DITSCF Admin Dashboard</span>
        <span class="text-white ms-auto">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
    </div>
</nav>

<!-- Main Content -->
<div class="content" id="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">Add Contribution</div>
            <div class="card-body">
                <?php if ($successMessage): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
                <?php elseif ($errorMessage): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
                <?php endif; ?>

                <form method="POST" class="needs-validation" novalidate>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="yes" id="addNewMemberCheckbox" name="add_new_member" <?= isset($_POST['add_new_member']) ? 'checked' : '' ?> />
                        <label class="form-check-label" for="addNewMemberCheckbox">Add New Member</label>
                    </div>

                    <div id="existingMemberSelect" class="mb-3" style="<?= isset($_POST['add_new_member']) ? 'display:none;' : '' ?>">
                        <label for="member_id" class="form-label">Select Member</label>
                        <select class="form-select" id="member_id" name="member_id" <?= isset($_POST['add_new_member']) ? '' : 'required' ?>>
                            <option value="" selected disabled>-- Choose Member --</option>
                            <?php while ($member = $members->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($member['id']) ?>" <?= (isset($_POST['member_id']) && $_POST['member_id'] == $member['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($member['full_name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="invalid-feedback">Please select a member.</div>
                    </div>

                    <div id="newMemberFields" style="<?= isset($_POST['add_new_member']) ? 'display:block;' : 'display:none;' ?>">
                        <div class="mb-3">
                            <label for="new_member_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="new_member_name" name="new_member_name" value="<?= htmlspecialchars($_POST['new_member_name'] ?? '') ?>" />
                        </div>
                        <div class="mb-3">
                            <label for="new_member_phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="new_member_phone" name="new_member_phone" value="<?= htmlspecialchars($_POST['new_member_phone'] ?? '') ?>" />
                        </div>
                        <div class="mb-3">
                            <label for="new_member_course" class="form-label">Course</label>
                            <select class="form-select" id="new_member_course" name="new_member_course">
                                <option value="">Select Course</option>
                                <option value="Computer Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Computer Engineering' ? 'selected' : '' ?>>Computer Engineering</option>
                                <option value="Information Technology" <?= ($_POST['new_member_course'] ?? '') === 'Information Technology' ? 'selected' : '' ?>>Information Technology</option>
                                <option value="Renewable and Electrical Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Renewable and Electrical Engineering' ? 'selected' : '' ?>>Renewable and Electrical Engineerings</option>
                                <option value="Biomedical Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Biomedical Engineering' ? 'selected' : '' ?>>Biomedical Engineering</option>
                                <option value="Electrical Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Electrical Engineering' ? 'selected' : '' ?>>Electrical Engineering</option>
                                <option value="Civil Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Civil Engineering' ? 'selected' : '' ?>>Civil Engineering</option>
                                <option value="Mechanical Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Mechanical Engineerings' ? 'selected' : '' ?>>Mechanical Engineering</option>
                                <option value="Mining Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Mining Engineering' ? 'selected' : '' ?>>Mining Engineering</option>
                                <option value="Oil and Gas Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Oil and Gas Engineering' ? 'selected' : '' ?>>Oil and Gas Engineering</option>
                                <option value="Communication System Technology" <?= ($_POST['new_member_course'] ?? '') === 'Communication System Technology' ? 'selected' : '' ?>>Communication System Technology</option>
                                <option value="Multimedia and Film Technology" <?= ($_POST['new_member_course'] ?? '') === 'Multimedia and Film Technology' ? 'selected' : '' ?>>Multimedia and Film Technology</option>
                                <option value="Telecommunication Engineering" <?= ($_POST['new_member_course'] ?? '') === 'Telecommunication Engineering' ? 'selected' : '' ?>>Telecommunication Engineering</option>
                                <option value="Food Science Technology" <?= ($_POST['new_member_course'] ?? '') === 'Food Science Technology' ? 'selected' : '' ?>>Food Science Technology</option>
                                <option value="Laboratory Science" <?= ($_POST['new_member_course'] ?? '') === 'Laboratory Science' ? 'selected' : '' ?>>Laboratory ScienceComputer Science</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="new_member_gender" class="form-label">Gender</label>
                            <select class="form-select" id="new_member_gender" name="new_member_gender">
                                <option value="">Select Gender</option>
                                <option value="Male" <?= ($_POST['new_member_gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= ($_POST['new_member_gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="new_member_year" class="form-label">Year of Study</label>
                                <select class="form-select" id="new_member_year" name="new_member_year">
                                    <option value="">Select Year</option>
                                    <option value="1st Year" <?= ($_POST['new_member_year'] ?? '') === '1st Year' ? 'selected' : '' ?>>1st Year</option>
                                    <option value="2nd Year" <?= ($_POST['new_member_year'] ?? '') === '2nd Year' ? 'selected' : '' ?>>2nd Year</option>
                                    <option value="3rd Year" <?= ($_POST['new_member_year'] ?? '') === '3rd Year' ? 'selected' : '' ?>>3rd Year</option>
                                    <option value="4th Year" <?= ($_POST['new_member_year'] ?? '') === '4th Year' ? 'selected' : '' ?>>4th Year</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="new_member_level" class="form-label">Level</label>
                                <select class="form-select" id="new_member_level" name="new_member_level">
                                    <option value="">Select Level</option>
                                    <option value="Diploma" <?= ($_POST['new_member_level'] ?? '') === 'Diploma' ? 'selected' : '' ?>>Diploma</option>
                                    <option value="Bachelor" <?= ($_POST['new_member_level'] ?? '') === 'Bachelor' ? 'selected' : '' ?>>Bachelor</option>
                                    <option value="Masters" <?= ($_POST['new_member_level'] ?? '') === 'Masters' ? 'selected' : '' ?>>Masters</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 mt-2">
                            <label for="new_member_status" class="form-label">Study Status</label>
                            <select class="form-select" id="new_member_status" name="new_member_status">
                                <option value="">Select Status</option>
                                <option value="Continuing" <?= ($_POST['new_member_status'] ?? '') === 'Continuing' ? 'selected' : '' ?>>Continuing</option>
                                <option value="Postponed" <?= ($_POST['new_member_status'] ?? '') === 'Postponed' ? 'selected' : '' ?>>Postponed</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Contribution Amount (TZS)</label>
                        <input type="number" min="1" class="form-control" id="amount" name="amount" value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>" required />
                        <div class="invalid-feedback">Please enter a valid amount.</div>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Contribution Date</label>
                        <input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($_POST['date'] ?? '') ?>" required />
                        <div class="invalid-feedback">Please select a date.</div>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary w-100 mt-2">Add Contribution</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer id="footer">&copy; <?= date("Y") ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('content');
const footer = document.getElementById('footer');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    content.classList.toggle('shift');
    footer.classList.toggle('shift');
});

const addNewMemberCheckbox = document.getElementById('addNewMemberCheckbox');
const existingMemberSelect = document.getElementById('existingMemberSelect');
const newMemberFields = document.getElementById('newMemberFields');

addNewMemberCheckbox.addEventListener('change', () => {
    if (addNewMemberCheckbox.checked) {
        existingMemberSelect.style.display = 'none';
        newMemberFields.style.display = 'block';
        document.getElementById('member_id').required = false;
        document.getElementById('new_member_name').required = true;
        document.getElementById('new_member_phone').required = true;
    } else {
        existingMemberSelect.style.display = 'block';
        newMemberFields.style.display = 'none';
        document.getElementById('member_id').required = true;
        document.getElementById('new_member_name').required = false;
        document.getElementById('new_member_phone').required = false;
    }
});

// Form validation
(function () {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
</body>
</html>
