<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

// Initialize filters
$filters = [
    'gender' => '',
    'role' => '',
    'study_status' => '',
    'level' => '',
    'year_of_study' => '',
    'course' => ''
];

// Collect filter values from GET
foreach ($filters as $key => &$value) {
    if (isset($_GET[$key]) && $_GET[$key] !== '') {
        $value = $_GET[$key];
    }
}

// Build query dynamically
$query = "SELECT * FROM members WHERE 1=1";
$params = [];
$types = '';

foreach ($filters as $key => $value) {
    if ($value !== '') {
        $query .= " AND $key = ?";
        $params[] = $value;
        $types .= 's';
    }
}
$query .= " ORDER BY created_at DESC";

// Prepare statement
$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Members | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --light: #efefef;
}
/* Layout */
html, body {height: 100%; margin: 0;}
body {font-family: 'Lato', sans-serif; background: var(--light); display: flex; flex-direction: column; min-height: 100vh;}
.navbar {background: var(--navy) !important; z-index: 1100;}
.navbar-brand {font-family: 'Montserrat', sans-serif; font-weight: 700;}
.sidebar {position: fixed; top: 0; left: 0; width: 260px; height: 100%; background: var(--navy); padding-top: 80px; overflow-y: auto; transform: translateX(-260px); transition: transform 0.3s ease; z-index: 1050;}
.sidebar.open {transform: translateX(0);}
.sidebar a {display: flex; align-items: center; gap: 10px; padding: 12px 22px; color: #fff; text-decoration: none; font-weight: 500;}
.sidebar a:hover {background: rgba(255,255,255,0.15); color: var(--gold);}
.menu-header {color: var(--gold); font-weight: 700; padding: 0 22px 10px;}
.submenu a {padding-left: 45px; font-size: 14px;}
.content {flex: 1; padding: 90px 30px 30px; transition: margin-left 0.3s ease;}
.content.shift {margin-left: 260px;}
.table {background: #fff; border-radius: 12px; overflow: hidden;}
.table-brand {background: var(--navy); color: #fff;}
.btn-primary {background: var(--gold); border: none; color: #000;}
.btn-primary:hover {background: #d4983f;}
footer {background: var(--navy); color: #fff; text-align: center; padding: 15px; font-size: 14px; transition: margin-left 0.3s ease;}
footer.shift {margin-left: 260px;}
@media (max-width: 768px) {.content.shift, footer.shift {margin-left: 0;}}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="menu-header">ADMIN MENU</div>
    <a href="admin_dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>
    <a href="#membersSubmenu" data-bs-toggle="collapse">
        <i class="bi bi-people-fill"></i> Manage Members
        <i class="bi bi-caret-down-fill ms-auto"></i>
    </a>
    <div class="collapse submenu show" id="membersSubmenu">
        <a href="manage_members.php">View Members</a>
        <a href="add_member.php">Add Member</a>
    </div>
    <a href="#servicesSubmenu" data-bs-toggle="collapse">
        <i class="bi bi-gear-fill"></i> Manage Services
        <i class="bi bi-caret-down-fill ms-auto"></i>
    </a>
    <div class="collapse submenu" id="servicesSubmenu">
        <a href="manage_services.php">View Services</a>
        <a href="view_selected_services.php">View Selected Services</a>
    </div>

    <a href="manage_events.php"><i class="bi bi-calendar-event-fill"></i> Manage Events</a>
    <a href="manage_attendance.php"><i class="bi bi-calendar-check-fill"></i> Manage Attendance</a>
    <a href="add_contribution.php"><i class="bi bi-cash-stack"></i> Add Contribution</a>
    <a href="manage_announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
    <a href="report.php"><i class="bi bi-bar-chart-fill"></i> Reports</a>
    <a href="admin_logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-dark fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-light" id="toggleSidebar"><i class="bi bi-list"></i></button>
        <span class="navbar-brand ms-3">DITSCF Admin Dashboard</span>
        <span class="text-white ms-auto">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
    </div>
</nav>

<!-- CONTENT -->
<div class="content" id="content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h3 class="header-title text-center w-100 w-md-auto">Manage Members</h3>
            <div class="d-flex gap-2 flex-wrap">
                <a href="export_members_pdf.php?<?= http_build_query($_GET) ?>" class="btn btn-danger"><i class="bi bi-file-earmark-pdf-fill"></i> PDF</a>
                <a href="export_members_excel.php?<?= http_build_query($_GET) ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel-fill"></i> Excel</a>
                <a href="add_member.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Member</a>
            </div>
        </div>

        <!-- FILTER FORM -->
        <form class="mb-3 row g-2 align-items-end" method="GET">
            <div class="col-md-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="">All</option>
                    <option value="Male" <?= $filters['gender']=='Male'?'selected':'' ?>>Male</option>
                    <option value="Female" <?= $filters['gender']=='Female'?'selected':'' ?>>Female</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="">All</option>
                    <option value="student" <?= $filters['role']=='student'?'selected':'' ?>>Student</option>
                    <option value="associate" <?= $filters['role']=='associate'?'selected':'' ?>>Associate</option>
                    <option value="missionary" <?= $filters['role']=='missionary'?'selected':'' ?>>Missionary</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Study Status</label>
                <select name="study_status" class="form-select">
                    <option value="">All</option>
                    <option value="Continuing" <?= $filters['study_status']=='Continuing'?'selected':'' ?>>Continuing</option>
                    <option value="Postponed" <?= $filters['study_status']=='Postponed'?'selected':'' ?>>Postponed</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Level</label>
                <select name="level" class="form-select">
                    <option value="">All</option>
                    <option value="Diploma" <?= $filters['level']=='Diploma'?'selected':'' ?>>Diploma</option>
                    <option value="Bachelor" <?= $filters['level']=='Bachelor'?'selected':'' ?>>Bachelor</option>
                    <option value="Masters" <?= $filters['level']=='Masters'?'selected':'' ?>>Masters</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Year</label>
                <select name="year_of_study" class="form-select">
                    <option value="">All</option>
                    <option value="1st Year" <?= $filters['year_of_study']=='1st Year'?'selected':'' ?>>1st Year</option>
                    <option value="2nd Year" <?= $filters['year_of_study']=='2nd Year'?'selected':'' ?>>2nd Year</option>
                    <option value="3rd Year" <?= $filters['year_of_study']=='3rd Year'?'selected':'' ?>>3rd Year</option>
                    <option value="4th Year" <?= $filters['year_of_study']=='4th Year'?'selected':'' ?>>4th Year</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Course</label>
                <select name="course" class="form-select">
                    <option value="">All</option>
                    <?php
                    $courses = [
                        'Computer Engineering','Information Technology','Renewable and Electrical Engineering',
                        'Biomedical Engineering','Electrical Engineering','Civil Engineering','Mechanical Engineering',
                        'Mining Engineering','Oil and Gas Engineering','Communication System Technology',
                        'Multmedia and Film Technology','Laboratory Science','Food Science Technology','Telecommunication Engineering'
                    ];
                    foreach($courses as $course){
                        $selected = ($filters['course']==$course) ? 'selected' : '';
                        echo "<option value=\"$course\" $selected>$course</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-12 mt-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <?php if(array_filter($filters)): ?>
                    <a href="manage_members.php" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-brand">
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th width="140">Actions</th>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['gender']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['course']) ?></td>
                        <td><?= htmlspecialchars($row['year_of_study']) ?></td>
                        <td><?= htmlspecialchars($row['level']) ?></td>
                        <td><?= htmlspecialchars($row['study_status']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>
                            <a href="edit_member.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_member.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this member?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer id="footer">
    &copy; <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

<!-- SCRIPTS -->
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
</script>

</body>
</html>
