<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$member_id = $_SESSION['member_id'];

/* =========================
   MEMBER INFO
========================= */
$stmt = $conn->prepare("SELECT full_name, phone FROM members WHERE id = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();
$stmt->close();

$full_name = $member['full_name'] ?? '';
$phone     = $member['phone'] ?? '';

/* =========================
   COUNT PENDING CONTRIBUTIONS
========================= */
$stmt = $conn->prepare("
    SELECT COUNT(*) 
    FROM contributions 
    WHERE member_id = ? AND status = 'pending'
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$stmt->bind_result($pending_count);
$stmt->fetch();
$stmt->close();

/* =========================
   APPROVED CONTRIBUTIONS LIST
========================= */
$contributions = [];
$stmt = $conn->prepare("
    SELECT amount, date 
    FROM contributions 
    WHERE member_id = ? AND status = 'approved'
    ORDER BY date DESC
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $contributions[] = $row;
}
$stmt->close();

/* =========================
   SUMMARY (APPROVED ONLY)
========================= */
$total_count  = count($contributions);
$total_amount = 0;

foreach ($contributions as $c) {
    $total_amount += $c['amount'];
}

/* =========================
   CHART DATA (APPROVED ONLY)
========================= */
$chart_labels = [];
$chart_values = [];

$stmt = $conn->prepare("
    SELECT date, SUM(amount) AS total 
    FROM contributions 
    WHERE member_id = ? AND status = 'approved'
    GROUP BY date
    ORDER BY date
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $chart_labels[] = $row['date'];
    $chart_values[] = $row['total'];
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Contributions</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome (REQUIRED FOR ICONS) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">


<style>
body {
    font-family: 'Lato', sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background-color: #efefef;
}
h3 {
    font-family: 'Montserrat', sans-serif;
    color: #0a3e5b;
}
.navbar {
    background-color: #0a3e5b;
}
 .navbar-brand {
      display: flex;
      align-items: center;
      font-weight: 700;
      font-size: 1.3rem;
      color: #fff;
    }
    
    .navbar-logo {
  height: 60px;
  width: 60px;
  border-radius: 50%;
  object-fit: cover;
  margin-right: 10px;
}
.nav-link {
    color: #fff !important;
}
.nav-link:hover {
    color: #e2a54d !important;
}
.contributions-container {
    flex: 1;
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,.1);
}
footer {
    background-color: #0a3e5b;
    color: #e2a54d;
    text-align: center;
    padding: 20px 0;
}
</style>
</head>

<body>

<!-- NAVBAR (UNCHANGED) -->
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="home.php">
      <img src="images/logo.jpg" alt="DITSCF Logo" class="navbar-logo">
      Mission Iringa
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home.php"><i class="fa-solid fa-house me-1"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php"><i class="fa-solid fa-church me-1"></i> Services</a></li>
        <li class="nav-item"><a class="nav-link" href="contribute.php"><i class="fa-solid fa-hand-holding-heart me-1"></i> Contribute</a></li>
        <li class="nav-item"><a class="nav-link" href="contributions_list.php"><i class="fa-solid fa-file-invoice-dollar me-1"></i> My Contributions</a></li>
        <li class="nav-item"><a class="nav-link" href="event_attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="fa-solid fa-bullhorn"></i> Announcements</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="member_profile.php"><i class="fa-solid fa-user-pen me-1"></i> Profile</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a></li>

      </ul>
    </div>
  </div>
</nav>

<div class="contributions-container">
<h3 class="text-center mb-4">My Contributions</h3>
 
<?php if ($pending_count > 0): ?>
<div class="alert alert-warning text-center">
You have <strong><?= $pending_count ?></strong> contribution(s) pending admin approval.
</div>
<?php endif; ?>


<!-- SUMMARY -->
<div class="row mb-4">
<div class="col-md-6 mb-3">
<div class="card shadow-sm border-0">
<div class="card-body text-center">
<h6 class="text-muted">Total Contributions</h6>
<h3 class="text-primary"><?= $total_count ?></h3>
</div>
</div>
</div>
<div class="col-md-6 mb-3">
<div class="card shadow-sm border-0">
<div class="card-body text-center">
<h6 class="text-muted">Total Amount (TZS)</h6>
<h3 class="text-success"><?= number_format($total_amount) ?></h3>
</div>
</div>
</div>
</div>

<!-- CHART -->
<div class="card shadow-sm border-0 mb-4">
<div class="card-body">
<h5 class="text-center mb-3">Contribution Trend</h5>
<canvas id="contributionChart"></canvas>
</div>
</div>

<!-- TABLE -->
<?php if ($total_count > 0): ?>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-primary">
<tr>
<th>#</th>
<th>Amount (TZS)</th>
<th>Date</th>
</tr>
</thead>
<tbody>
<?php foreach ($contributions as $i => $c): ?>
<tr>
<td><?= $i + 1 ?></td>
<td><?= number_format($c['amount']) ?></td>
<td><?= htmlspecialchars($c['date']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<div class="alert alert-info text-center">
You have not made any contributions yet.
</div>
<?php endif; ?>
</div>

<!-- FOOTER (UNCHANGED) -->
<footer>
<p class="mb-0">&copy; <?= date('Y') ?> DITSCF - Dar es Salaam Institute of Technology Students Christian Fellowship</p>
<small>One Family for the Gospel</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('contributionChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            label: 'Daily Contribution (TZS)',
            data: <?= json_encode($chart_values) ?>,
            borderWidth: 2,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
</body>
</html>
