<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

$sql = "
    SELECT 
        m.full_name,
        s.service_name,
        sm.joined_at
    FROM 
        service_members sm
    JOIN 
        members m ON sm.member_id = m.id
    JOIN 
        services s ON sm.service_id = s.id
    ORDER BY 
        sm.joined_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Selected Services | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<style>
:root {
    --navy:#0a3e5b;
    --gold:#e2a54d;
    --light:#efefef;
}

/* ============== Base ===============  */
html,body{
    height:100%;
    margin:0;
}
body{
    font-family:'Lato',sans-serif;
    background:var(--light);
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

/* ============== Navbar =========== */
.navbar{
    background:var(--navy)!important;
    z-index:1100;
}
.navbar-brand{
    font-family:'Montserrat',sans-serif;
    font-weight:700;
}

/* =============== Sidebar ============ */
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:260px;
    height:100%;
    background:var(--navy);
    padding-top:80px;
    overflow-y:auto;
    transform:translateX(-260px);
    transition:transform .3s ease;
    z-index:1050;
}
.sidebar.open{
    transform:translateX(0);
}
.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 22px;
    color:#fff;
    text-decoration:none;
    font-weight:500;
}
.sidebar a:hover{
    background:rgba(255,255,255,.15);
    color:var(--gold);
}
.menu-header{
    color:var(--gold);
    font-weight:700;
    margin-bottom:10px;
}
.submenu a{
    padding-left:45px;
    font-size:14px;
}

/* ============ Content ================= */
.content{
    flex:1;
    padding:90px 30px 30px;
    transition:margin-left .3s ease;
}
.content.shift{
    margin-left:260px;
}

/* ============== Table ==================== */
.table{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
}
.table-brand{
    background:var(--navy);
    color:#fff;
}

/* =============== Footer ================= */
footer{
    background:var(--navy);
    color:#fff;
    text-align:center;
    padding:15px;
    font-size:14px;
    transition:margin-left .3s ease;
}
footer.shift{
    margin-left:260px;
}

/* ============= Mobile ================*/
@media(max-width:768px){
    .content.shift,
    footer.shift{
        margin-left:0;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <div class="menu-header">ADMIN MENU</div>

  <a href="admin_dashboard.php">
    <i class="bi bi-house-door-fill"></i> Dashboard
  </a>

  <a href="#membersSubmenu" data-bs-toggle="collapse">
    <i class="bi bi-people-fill"></i> Manage Members
    <i class="bi bi-caret-down-fill ms-auto"></i>
  </a>
  <div class="collapse submenu" id="membersSubmenu">
    <a href="manage_members.php">View Members</a>
    <a href="add_member.php">Add Member</a>
  </div>

  <a href="#servicesSubmenu" data-bs-toggle="collapse">
    <i class="bi bi-gear-fill"></i> Manage Services
    <i class="bi bi-caret-down-fill ms-auto"></i>
  </a>
  <div class="collapse submenu show" id="servicesSubmenu">
    <a href="manage_services.php">View Services</a>
    <a href="view_selected_services.php">View Selected Services</a>
  </div>

  <a href="manage_events.php">
        <i class="bi bi-calendar-event-fill"></i> Manage Events
    </a>

     <a href="manage_attendance.php">
      <i class="bi bi-calendar-check-fill"></i> Manage Attendance
    </a>
    
  <a href="add_contribution.php">
    <i class="bi bi-cash-stack"></i> Add Contribution
  </a>

<a href="manage_announcements.php">
<i class="bi bi-megaphone-fill"></i> Announcements
</a>

  <a href="report.php">
    <i class="bi bi-bar-chart-fill"></i> Reports
  </a>

  <a href="admin_logout.php" class="text-danger">
    <i class="bi bi-box-arrow-right"></i> Logout
  </a>
</div>

<!-- NAVBAR -->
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

<!-- CONTENT -->
<div class="content" id="content">
  <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="header-title">Selected Services</h3>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-brand">
          <tr>
            <th>#</th>
            <th>Member Name</th>
            <th>Service Name</th>
            <th>Joined At</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php $i=1; while($row=$result->fetch_assoc()): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= htmlspecialchars($row['full_name']) ?></td>
              <td><?= htmlspecialchars($row['service_name']) ?></td>
              <td><?= htmlspecialchars($row['joined_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-center text-muted">No selected services found</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<!-- FOOTER -->
<footer id="footer">
  &copy; <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleBtn=document.getElementById('toggleSidebar');
const sidebar=document.getElementById('sidebar');
const content=document.getElementById('content');
const footer=document.getElementById('footer');

toggleBtn.addEventListener('click',()=>{
  sidebar.classList.toggle('open');
  content.classList.toggle('shift');
  footer.classList.toggle('shift');
});
</script>

</body>
</html>
