<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

// Existing totals
$totalMembers = $conn->query("SELECT COUNT(*) AS c FROM members")->fetch_assoc()['c'];
$totalContributions = $conn->query("SELECT COALESCE(SUM(amount),0) AS t FROM contributions")->fetch_assoc()['t'];
$totalServices = $conn->query("SELECT COUNT(*) AS s FROM services")->fetch_assoc()['s'];
$totalSelectedServices = $conn->query("SELECT COUNT(*) AS ss FROM service_members")->fetch_assoc()['ss'];

// New totals
$totalEvents = $conn->query("SELECT COUNT(*) AS e FROM events")->fetch_assoc()['e'];
$totalAttendedMembers = $conn->query("SELECT COUNT(DISTINCT member_id) AS am FROM event_attendance")->fetch_assoc()['am'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<style>
:root {
  --navy: #0a3e5b;
  --gold: #e2a54d;
  --light: #efefef;
}

/* Base */
html, body {
  height: 100%;
  margin: 0;
  display: flex;
  flex-direction: column;
  font-family: 'Lato', sans-serif;
  background: var(--light);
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
.sidebar a { display:flex; align-items:center; gap:10px; padding:12px 22px; color:#fff; text-decoration:none; font-weight:500; transition: background 0.2s, color 0.2s;}
.sidebar a:hover { background: rgba(255,255,255,0.12); color: var(--gold); }
.menu-header { color: var(--gold); font-weight:700; margin-bottom:10px; }
.submenu a { padding-left:45px; font-size:14px; }
.sidebar-home { display:flex; align-items:center; gap:12px; padding:14px 22px; margin-bottom:10px; background: rgba(255,255,255,0.15); color: var(--gold); font-weight:700; text-decoration:none; }
.sidebar-home:hover { background: rgba(255,255,255,0.25); color: #fff; }

/* Navbar */
.navbar { background: var(--navy)!important; z-index:1100; }
.navbar-brand { font-family: 'Montserrat', sans-serif; font-weight:700; }

/* Content */
.content {
  flex: 1;
  padding: 90px 30px 30px;
  margin-left: 0;
  transition: margin-left 0.3s ease;
}
.content.shift { margin-left: 260px; }

/* Cards */
.card { border:none; border-radius:14px; box-shadow:0 6px 16px rgba(0,0,0,0.08); text-align:center; padding:20px; }
.card-title { font-family:'Montserrat', sans-serif; color:var(--navy); font-weight:600; }
.card-value { font-size:2rem; font-weight:700; color: var(--gold); }


/* ===== STAT CARDS ===== */
.stat-card {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #fff;
  border-radius: 14px;
  padding: 14px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
  height: 100%;
}

.stat-icon {
  min-width: 44px;
  height: 44px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  color: #fff;
}

.bg-members { background: #0a3e5b; }
.bg-money { background: #198754; }
.bg-services { background: #6f42c1; }
.bg-selected { background: #0dcaf0; }
.bg-events { background: #fd7e14; }
.bg-attended { background: #dc3545; }

.stat-info {
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.stat-title {
  font-size: 12px;
  font-weight: 600;
  color: #555;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.stat-value {
  font-size: 18px;
  font-weight: 700;
  color: var(--gold);
  line-height: 1.2;
  word-break: break-word;
}

/* Mobile Optimization */
@media (max-width: 576px) {
  .stat-card {
    padding: 16px;
  }
  .stat-icon {
    min-width: 42px;
    height: 42px;
    font-size: 16px;
  }
  .stat-title {
    font-size: 13px;
  }
  .stat-value {
    font-size: 18px;
  }
}
/* ===== FIXED FOOTER ===== */
footer {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 50px;

  background: var(--navy);
  color: #fff;
  text-align: center;
  font-size: 14px;

  display: flex;
  align-items: center;
  justify-content: center;

  z-index: 1040;
  transition: margin-left 0.3s ease, width 0.3s ease;
}

/* Footer shifts when sidebar is open */
footer.shift {
  margin-left: 260px;
  width: calc(100% - 260px);
}

/* Mobile: footer always full width */
@media (max-width: 768px) {
  footer,
  footer.shift {
    margin-left: 0;
    width: 100%;
  }
}

/* Responsive */
@media(max-width:768px){
  .content.shift { margin-left:0; }
  .row.g-4 .col-md-2 { flex: 0 0 50%; max-width: 50%; margin-bottom: 1rem; }
  .row.g-4 .col-md-3 { flex: 0 0 50%; max-width: 50%; margin-bottom: 1rem; }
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
    <button class="btn btn-outline-light" id="toggleSidebar"><i class="bi bi-list"></i></button>
    <span class="navbar-brand ms-3">DITSCF Admin Dashboard</span>
    <div class="ms-auto d-flex align-items-center">
      <span class="text-white me-3">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
      <!-- Profile Dropdown -->
      <div class="dropdown">
        <button class="btn btn-outline-light dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-fill"></i> Profile
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
          <li><a class="dropdown-item" href="profile.php">Update Profile</a></li>
          <li><a class="dropdown-item text-danger" href="admin_logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="content" id="content">
  <div class="container-fluid">
   <div class="row g-3">

  <div class="col-lg-2 col-md-4 col-sm-6 col-6">
    <div class="stat-card">
      <div class="stat-icon bg-members">
        <i class="bi bi-people-fill"></i>
      </div>
      <div class="stat-info">
        <span class="stat-title">Total Members</span>
        <span class="stat-value"><?= $totalMembers ?></span>
      </div>
    </div>
  </div>

  <div class="col-lg-2 col-md-4 col-sm-6 col-6">
    <div class="stat-card">
      <div class="stat-icon bg-money">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div class="stat-info">
        <span class="stat-title">Total Contributions</span>
        <span class="stat-value"><?= number_format($totalContributions) ?> TZS</span>
      </div>
    </div>
  </div>

  <div class="col-lg-2 col-md-4 col-sm-6 col-6">
    <div class="stat-card">
      <div class="stat-icon bg-services">
        <i class="bi bi-gear-fill"></i>
      </div>
      <div class="stat-info">
        <span class="stat-title">Services</span>
        <span class="stat-value"><?= $totalServices ?></span>
      </div>
    </div>
  </div>

  <div class="col-lg-2 col-md-4 col-sm-6 col-6">
    <div class="stat-card">
      <div class="stat-icon bg-selected">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div class="stat-info">
        <span class="stat-title">Selected Services</span>
        <span class="stat-value"><?= $totalSelectedServices ?></span>
      </div>
    </div>
  </div>

  <div class="col-lg-2 col-md-4 col-sm-6 col-6">
    <div class="stat-card">
      <div class="stat-icon bg-events">
        <i class="bi bi-calendar-event-fill"></i>
      </div>
      <div class="stat-info">
        <span class="stat-title">Total Events</span>
        <span class="stat-value"><?= $totalEvents ?></span>
      </div>
    </div>
  </div>

  <div class="col-lg-2 col-md-4 col-sm-6 col-6">
    <div class="stat-card">
      <div class="stat-icon bg-attended">
        <i class="bi bi-calendar-check-fill"></i>
      </div>
      <div class="stat-info">
        <span class="stat-title">Members Attended</span>
        <span class="stat-value"><?= $totalAttendedMembers ?></span>
      </div>
    </div>
  </div>

</div>


<!-- Footer -->
<footer>
  &copy; <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('content');
const footer = document.querySelector('footer');

toggleBtn.addEventListener('click', () => {
  sidebar.classList.toggle('open');
  content.classList.toggle('shift');
  footer.classList.toggle('shift');
});
</script>

</body>
</html>
