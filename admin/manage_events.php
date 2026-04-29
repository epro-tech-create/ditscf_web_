<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

/* ================= DELETE EVENT ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Delete image if exists
    $img = $conn->query("SELECT image FROM events WHERE id=$id")->fetch_assoc();
    if (!empty($img['image'])) {
        @unlink("../uploads/events/".$img['image']);
    }

    $conn->query("DELETE FROM events WHERE id=$id");
    header("Location: manage_events.php");
    exit();
}

/* ================= EDIT MODE ================= */
$edit_event = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_event = $conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();
}

/* ================= UPDATE EVENT ================= */
if (isset($_POST['update'])) {
    $id        = (int)$_POST['event_id'];
    $title     = trim($_POST['title']);
    $date      = $_POST['event_date'];
    $deadline  = $_POST['attendance_deadline'];
    $location  = trim($_POST['location']);

    $imageSQL = "";
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time().'_'.uniqid().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/events/".$imageName);
        $imageSQL = ", image='$imageName'";
    }

    $conn->query("
        UPDATE events SET 
            title='$title',
            event_date='$date',
            location='$location',
            attendance_deadline='$deadline'
            $imageSQL
        WHERE id=$id
    ");

    header("Location: manage_events.php");
    exit();
}

/* ================= ADD EVENT ================= */
if (isset($_POST['add'])) {
    $title     = trim($_POST['title']);
    $date      = $_POST['event_date'];
    $deadline  = $_POST['attendance_deadline'];
    $location  = trim($_POST['location']);
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time().'_'.uniqid().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/events/".$imageName);
    }

    if ($title && $date && $location && $deadline) {
        $stmt = $conn->prepare("INSERT INTO events (title,event_date,location,attendance_deadline,image,status) VALUES (?,?,?,?,?,'inactive')");
        $stmt->bind_param("sssss", $title, $date, $location, $deadline, $imageName);
        $stmt->execute();
    }
}

/* ================= TOGGLE STATUS ================= */
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE events SET status=IF(status='active','inactive','active') WHERE id=$id");
}

/* ================= FETCH EVENTS ================= */
$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Events | DITSCF</title>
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
.active{background:rgba(255,255,255,.15);color:var(--gold)!important;}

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

/* Cards & Tables */
.card,.table-responsive{
    border-radius:12px;
    box-shadow:0 6px 16px rgba(0,0,0,.08);
}
.card-header{background:var(--navy);color:#fff;font-weight:600;}
.table th{background:var(--navy);color:#fff;}

/* Buttons */
.btn-primary{background:var(--gold);border:none;color:#000;}
.btn-primary:hover{background:#d4983f;}
.btn-warning{background:#0a7d4f;border:none;color:#fff;}
.btn-warning:hover{background:#065c36;}
.btn-danger{background:#dc3545;border:none;color:#fff;}
.btn-danger:hover{background:#b02a37;}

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

    <a href="manage_events.php">
        <i class="bi bi-calendar-event-fill"></i> Manage Events
    </a>
    <a href="manage_attendance.php"><i class="bi bi-calendar-check-fill"></i> Manage Attendance</a>
    <a href="add_contribution.php"><i class="bi bi-cash-stack"></i> Contributions</a>
    <a href="manage_announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
    <a href="report.php"><i class="bi bi-bar-chart-fill"></i> Reports</a>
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

<h3 class="mb-4">Manage Events</h3>

<!-- ADD / EDIT EVENT FORM -->
<div class="card mb-4">
<div class="card-body">
<h5 class="mb-3"><?= $edit_event ? 'Edit Event' : 'Add New Event' ?></h5>
<form method="POST" enctype="multipart/form-data" class="row g-3">

<?php if($edit_event): ?>
<input type="hidden" name="event_id" value="<?= $edit_event['id'] ?>">
<?php endif; ?>

<div class="col-md-4">
<input name="title" class="form-control" placeholder="Event Title"
value="<?= $edit_event['title'] ?? '' ?>" required>
</div>

<div class="col-md-4">
<input type="date" name="event_date" class="form-control"
value="<?= $edit_event['event_date'] ?? '' ?>" required>
</div>

<div class="col-md-4">
<input name="location" class="form-control" placeholder="Location"
value="<?= $edit_event['location'] ?? '' ?>" required>
</div>

<div class="col-md-4">
<label class="form-label">Attendance Deadline</label>
<input type="date" name="attendance_deadline" class="form-control"
value="<?= $edit_event['attendance_deadline'] ?? '' ?>" required>
</div>

<div class="col-md-4">
<label class="form-label">Event Poster</label>
<input type="file" name="image" class="form-control">
<?php if(!empty($edit_event['image'])): ?>
<small class="text-muted">Current image exists</small>
<?php endif; ?>
</div>

<div class="col-12">
<button class="btn btn-primary">
<i class="bi bi-save"></i> <?= $edit_event ? 'Update Event' : 'Add Event' ?>
</button>
<?php if($edit_event): ?>
<a href="manage_events.php" class="btn btn-secondary ms-2">Cancel</a>
<?php endif; ?>
</div>

<input type="hidden" name="<?= $edit_event ? 'update' : 'add' ?>">
</form>
</div>
</div>

<!-- EVENTS TABLE -->
<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>#</th>
<th>Poster</th>
<th>Title</th>
<th>Date</th>
<th>Deadline</th>
<th>Location</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($e=$events->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $e['image'] ? "<img src='../uploads/events/{$e['image']}' width='60'>" : '—' ?></td>
<td><?= htmlspecialchars($e['title']) ?></td>
<td><?= date('d M Y',strtotime($e['event_date'])) ?></td>
<td><?= date('d M Y',strtotime($e['attendance_deadline'])) ?></td>
<td><?= htmlspecialchars($e['location']) ?></td>
<td>
<span class="badge <?= $e['status']=='active'?'bg-success':'bg-secondary' ?>">
<?= ucfirst($e['status']) ?>
</span>
</td>
<td>
<a href="?edit=<?= $e['id'] ?>" class="btn btn-sm btn-primary me-1">
<i class="bi bi-pencil-square"></i>
</a>
<a href="?delete=<?= $e['id'] ?>" class="btn btn-sm btn-danger me-1" onclick="return confirm('Delete this event?')">
<i class="bi bi-trash-fill"></i>
</a>
<a href="?toggle=<?= $e['id'] ?>" class="btn btn-sm btn-warning">
Toggle
</a>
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
