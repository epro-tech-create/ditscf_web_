<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

/* ================= FILTER LOGIC ================= */
$where = "WHERE contributions.amount > 0";
$params = [];
$types  = "";

// Date filter
if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $where .= " AND contributions.date BETWEEN ? AND ?";
    $params[] = $_GET['start_date'];
    $params[] = $_GET['end_date'];
    $types .= "ss";
}

// Status filter
if (!empty($_GET['status'])) {
    $where .= " AND contributions.status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

$sql = "SELECT contributions.*, members.full_name, members.phone
        FROM contributions
        JOIN members ON contributions.member_id = members.id
        $where
        ORDER BY contributions.date DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$contributions = [];
$totalApproved = 0;

while ($row = $result->fetch_assoc()) {
    $contributions[] = $row;
    if ($row['status'] === 'approved') {
        $totalApproved += $row['amount'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contribution Reports | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --navy:#0a3e5b;
    --gold:#e2a54d;
    --light:#efefef;
}

html, body {
    height: 100%;
    margin: 0;
}

body {
    font-family: 'Lato', sans-serif;
    background: var(--light);
    display: flex;
    flex-direction: column;
}

/* ================= SIDEBAR ================= */
.sidebar {
    position: fixed;
    top: 0; left: 0;
    width: 260px; height: 100%;
    background: var(--navy);
    padding-top: 80px;
    transform: translateX(-260px);
    transition: .3s;
    z-index: 1050;
}
.sidebar.open { transform: translateX(0); }
.sidebar a { display: flex; align-items: center; gap: 10px; padding: 12px 22px; color: #fff; text-decoration: none; }
.sidebar a:hover { background: rgba(255,255,255,.12); color: var(--gold); }
.sidebar-home { background: rgba(255,255,255,.15); color: var(--gold); font-weight:700; margin-bottom:10px; }
.sidebar-home:hover { background: rgba(255,255,255,.25); color:#fff; }
.menu-header { color: var(--gold); font-weight: 700; margin-bottom: 10px; }
.submenu a { padding-left: 45px; font-size: 14px; }

/* ================= NAVBAR ================= */
.navbar { background: var(--navy) !important; z-index: 1100; }
.navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 700; }

/* ================= CONTENT ================= */
.content {
    flex: 1;
    padding: 90px 30px 30px;
    margin-left: 0;
    transition: margin-left .3s;
}
.content.shift { margin-left: 260px; }

/* ================= CARD ================= */
.card { border:none; border-radius:14px; box-shadow:0 6px 16px rgba(0,0,0,.08); }
.card-header { background: var(--navy); color:#fff; font-weight:600; }

/* ================= BUTTONS ================= */
.btn-primary { background: var(--gold); border:none; color:#000; }
.btn-primary:hover { background: #d4983f; }
.btn-actions .btn { margin-right: 5px; }

/* ================= TABLE ================= */
.table th, .table td { vertical-align: middle; }

/* ================= FOOTER ================= */
footer {
   background: var(--navy);
  color: #fff;
  text-align: center;
  padding: 15px;
  font-size: 14px;
  transition: margin-left 0.3s ease;
}
footer.shift {
  margin-left: 260px;
}
/* ================= RESPONSIVE ================= */
@media(max-width:768px) {
    .content.shift, footer.shift { margin-left:0; width:100%; }
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <div class="menu-header px-3">ADMIN MENU</div>

  <a href="admin_dashboard.php" class="sidebar-home"><i class="bi bi-house-door-fill"></i> Dashboard</a>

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

  <!-- FILTER CARD -->
  <div class="card mb-4">
    <div class="card-header">Filter Contributions</div>
    <div class="card-body">
      <form class="row g-3" method="GET">
        <div class="col-md-4"><label>Start Date</label><input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($_GET['start_date'] ?? '') ?>"></div>
        <div class="col-md-4"><label>End Date</label><input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($_GET['end_date'] ?? '') ?>"></div>
        <div class="col-md-3">
<label>Status</label>
            <select name="status" class="form-control">
            <option value="">All</option>
            <option value="pending" <?= (@$_GET['status']=='pending')?'selected':'' ?>>Pending</option>
            <option value="approved" <?= (@$_GET['status']=='approved')?'selected':'' ?>>Approved</option>
            <option value="rejected" <?= (@$_GET['status']=='rejected')?'selected':'' ?>>Rejected</option>
            </select>
            </div>
        <div class="col-md-4 d-flex align-items-end">
          <button class="btn btn-primary me-2">Filter</button>
          <a href="report.php" class="btn btn-secondary">Reset</a>
        </div>
      </form>
    </div>
  </div>

  <!-- EXPORT BUTTONS -->
  <div class="mb-3">
    <a href="export_pdf.php?service_id=<?= $_GET['service_id'] ?? '' ?>&start_date=<?= $_GET['start_date'] ?? '' ?>&end_date=<?= $_GET['end_date'] ?? '' ?>" class="btn btn-danger me-2">
      <i class="bi bi-file-earmark-pdf-fill"></i> PDF</a>
<a href="export_excel.php?service_id=<?= $_GET['service_id'] ?? '' ?>&start_date=<?= $_GET['start_date'] ?? '' ?>&end_date=<?= $_GET['end_date'] ?? '' ?>" class="btn btn-success">
    <i class="bi bi-file-earmark-excel-fill"></i> Excel
</a>

  </div>

  <!-- CONTRIBUTION LIST -->
  <div class="card">
    <div class="card-header">Contribution List</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Status</th>
            <th width="300">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php $i=1; foreach($contributions as $c): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($c['full_name']) ?></td>
            <td><?= htmlspecialchars($c['phone']) ?></td>
            <td><?= number_format($c['amount'],2) ?></td>
            <td><?= $c['date'] ?></td>
            <td>
              <?php if($c['status']=='pending'): ?>
<span class="badge bg-warning text-dark">Pending</span>
<?php elseif($c['status']=='approved'): ?>
<span class="badge bg-success">Approved</span>
<?php else: ?>
<span class="badge bg-danger">Rejected</span>
<?php endif; ?>
</td>
<td class="btn-actions">
<?php if($c['status']=='pending'): ?>
<a href="approve_contribution.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-success">Approve</a>
<a href="reject_contribution.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
<a href="view_transaction.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-primary">View Proof</a>

<?php endif; ?>
<a href="edit_contribution.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="delete_contribution.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger"
onclick="return confirm('Delete this contribution?');">Delete</a>
</td>
</tr>>
        <?php endforeach; ?>
        </tbody>
      </table>
     <h5 class="mt-3">
Total Approved: <span class="text-success">TZS <?= number_format($totalApproved,2) ?></span>
</h5>
    </div>
  </div>

</div>

<!-- FOOTER -->
<footer id="footer">
  © <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('content');
const footer = document.getElementById('footer');

document.getElementById('toggleSidebar').onclick = () => {
    sidebar.classList.toggle('open');
    content.classList.toggle('shift');
    footer.classList.toggle('shift');
};
</script>
</body>
</html>
