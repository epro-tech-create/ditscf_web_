<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

/* FETCH EVENTS */
$events = $conn->query("SELECT id, title, event_date FROM events ORDER BY event_date DESC");

/* FILTERS */
$event_id = $_GET['event_id'] ?? '';
$response_filter = $_GET['response'] ?? '';
$attendance = null;

if ($event_id) {

    $sql = "
        SELECT m.full_name, m.phone, ea.response
        FROM event_attendance ea
        JOIN members m ON ea.member_id = m.id
        WHERE ea.event_id = ?
    ";

    if ($response_filter === 'yes' || $response_filter === 'no') {
        $sql .= " AND ea.response = ?";
    }

    $sql .= " ORDER BY m.full_name";

    $stmt = $conn->prepare($sql);

    if ($response_filter === 'yes' || $response_filter === 'no') {
        $stmt->bind_param("is", $event_id, $response_filter);
    } else {
        $stmt->bind_param("i", $event_id);
    }

    $stmt->execute();
    $attendance = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Attendance | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --navy:#0a3e5b;
    --gold:#e2a54d;
    --light:#efefef;
}
html,body{
    height:100%;
    margin:0;
    font-family:'Lato',sans-serif;
    background:var(--light);
    display:flex;
    flex-direction:column;
}

/* Sidebar */
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:260px;
    height:100%;
    background:var(--navy);
    padding-top:80px;
    transform:translateX(-260px);
    transition:.3s;
    z-index:1050;
}
.sidebar.open{transform:translateX(0);}
.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 22px;
    color:#fff;
    text-decoration:none;
    font-weight:500;
}
.sidebar a:hover{background:rgba(255,255,255,.12);color:var(--gold);}
.menu-header{color:var(--gold);font-weight:700;margin-bottom:10px;}
.submenu a{padding-left:45px;font-size:14px;}

/* Navbar */
.navbar{background:var(--navy)!important;z-index:1100;}
.navbar-brand{font-weight:700;}

/* Content */
.content{
    flex:1;
    padding:90px 30px 30px;
    transition:.3s;
}
.content.shift{margin-left:260px;}

/* Card */
.card,.table-responsive{
    border-radius:12px;
    box-shadow:0 6px 16px rgba(0,0,0,.08);
}
.card-header{background:var(--navy);color:#fff;font-weight:600;}
.table th{background:var(--navy);color:#fff;}

/* Footer */
footer{
    background:var(--navy);
    color:#fff;
    text-align:center;
    padding:15px;
    font-size:14px;
    transition:.3s;
}
footer.shift{margin-left:260px;}

@media(max-width:768px){
    .content.shift,footer.shift{margin-left:0;}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="menu-header px-3">ADMIN MENU</div>
    <a href="admin_dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>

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
    <div class="collapse submenu" id="servicesSubmenu">
        <a href="manage_services.php">View Services</a>
        <a href="view_selected_services.php">Selected Services</a>
    </div>

    <a href="manage_events.php"><i class="bi bi-calendar-event-fill"></i> Manage Events</a>
    <a href="manage_attendance.php" class="active"><i class="bi bi-calendar-check-fill"></i> Manage Attendance</a>
    <a href="add_contribution.php"><i class="bi bi-cash-stack"></i> Contributions</a>
    <a href="manage_announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
    <a href="report.php"><i class="bi bi-bar-chart-fill"></i> Reports</a>
    <a href="admin_logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-dark fixed-top">
<div class="container-fluid">
    <button class="btn btn-outline-light" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>
    <span class="navbar-brand ms-3">DITSCF Admin Dashboard</span>
    <span class="text-white ms-auto">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
</div>
</nav>

<!-- CONTENT -->
<div class="content" id="content">
<div class="container-fluid">

<h3 class="mb-4">Event Attendance</h3>

<!-- FILTER -->
<div class="card mb-4">
<div class="card-body">
<form method="GET" class="row g-3">

<div class="col-md-5">
<select name="event_id" class="form-control" required>
<option value="">-- Select Event --</option>
<?php while($e=$events->fetch_assoc()): ?>
<option value="<?= $e['id'] ?>" <?= $event_id==$e['id']?'selected':'' ?>>
<?= htmlspecialchars($e['title']) ?> (<?= date('d M Y',strtotime($e['event_date'])) ?>)
</option>
<?php endwhile; ?>
</select>
</div>

<div class="col-md-4">
<select name="response" class="form-control">
<option value="">-- All Responses --</option>
<option value="yes" <?= $response_filter=='yes'?'selected':'' ?>>Attending</option>
<option value="no" <?= $response_filter=='no'?'selected':'' ?>>Not Attending</option>
</select>
</div>

<div class="col-md-3">
<button class="btn btn-primary w-100">
<i class="bi bi-search"></i> View
</button>
</div>

</form>
</div>
</div>

<?php if($attendance): ?>

<!-- EXPORT -->
<div class="mb-3">
<a href="export_attendance_pdf.php?event_id=<?= $event_id ?>&response=<?= $response_filter ?>"
   class="btn btn-danger me-2">
<i class="bi bi-file-earmark-pdf-fill"></i> PDF
</a>

<a href="export_attendance_excel.php?event_id=<?= $event_id ?>&response=<?= $response_filter ?>"
   class="btn btn-success">
<i class="bi bi-file-earmark-excel-fill"></i> Excel
</a>
</div>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>#</th>
<th>Member Name</th>
<th>Phone</th>
<th>Response</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row=$attendance->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['full_name']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td>
<span class="badge <?= $row['response']=='yes'?'bg-success':'bg-danger' ?>">
<?= strtoupper($row['response']) ?>
</span>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php endif; ?>

</div>
</div>

<!-- FOOTER -->
<footer id="footer">
© <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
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
