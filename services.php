<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$member_id = $_SESSION['member_id'];

/* COUNT HOW MANY SERVICES USER HAS JOINED */
$countStmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM service_members
    WHERE member_id = ?
");
$countStmt->bind_param("i", $member_id);
$countStmt->execute();
$joinedCount = $countStmt->get_result()->fetch_assoc()['total'];

/* FETCH ONLY SERVICES NOT YET SELECTED BY THIS USER */
$stmt = $conn->prepare("
    SELECT id, service_name, location, date, description
    FROM services
    WHERE id NOT IN (
        SELECT service_id FROM service_members WHERE member_id = ?
    )
    ORDER BY service_name ASC
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Mission Services</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
  font-family:'Lato', sans-serif;
  display:flex;
  flex-direction:column;
  min-height:100vh;
  background:#efefef;
  color:#191919;
}
h3{
  font-family:'Montserrat', sans-serif;
  color:#0a3e5b;
}

/* NAVBAR */
.navbar{background:#0a3e5b;}
.navbar-brand{
  display:flex;
  align-items:center;
  font-weight:700;
  font-size:1.3rem;
  color:#fff;
}
.navbar-logo{
  height:60px;
  width:60px;
  border-radius:50%;
  object-fit:cover;
  margin-right:10px;
}
.nav-link{
  color:#fff !important;
  font-weight:500;
}
.nav-link:hover{
  color:#e2a54d !important;
}

/* CONTENT CARD */
.content-card{
  max-width:900px;
  margin:20px auto;
  border-radius:12px;
  background:#fff;
  padding:20px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* TABLE */
.table thead{
  background:#0a3e5b;
  color:#fff;
}
.table tbody tr:hover{
  background:#f0f0f0;
}

/* BUTTON */
.btn-submit{
  background:#e2a54d;
  color:#fff;
  font-weight:600;
  border-radius:6px;
  padding:10px 25px;
}
.btn-submit:hover{
  background:#92d8ff;
  color:#fff;
}

/* FOOTER */
footer{
  margin-top:auto;
  background:#0a3e5b;
  color:white;
  padding:20px 0;
  text-align:center;
}

@media(max-width:576px){
  .content-card{max-width:95%;}
  .btn-submit{width:100%;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
<div class="container">
  <a class="navbar-brand" href="home.php">
    <img src="images/logo.jpg" class="navbar-logo">
    Mission Iringa
  </a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="home.php"><i class="fa fa-house me-1"></i> Home</a></li>
      <li class="nav-item"><a class="nav-link" href="services.php"><i class="fa fa-church me-1"></i> Services</a></li>
      <li class="nav-item"><a class="nav-link" href="contribute.php"><i class="fa fa-hand-holding-heart me-1"></i> Contribute</a></li>
      <li class="nav-item"><a class="nav-link" href="contributions_list.php"><i class="fa fa-file-invoice-dollar me-1"></i> My Contributions</a></li>
      <li class="nav-item"><a class="nav-link" href="event_attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a></li>
      <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="fa fa-bullhorn"></i> Announcements</a></li>
       <li class="nav-item"><a class="nav-link text-warning" href="member_profile.php"><i class="fa-solid fa-user-pen me-1"></i> Profile</a></li>
      <li class="nav-item"><a class="nav-link text-warning" href="logout.php"><i class="fa fa-right-from-bracket me-1"></i> Logout</a></li>
    </ul>
  </div>
</div>
</nav>

<!-- CONTENT -->
<div class="container content-card">

<h3 class="text-center mb-4">Mission Services</h3>

<?php if ($joinedCount >= 3): ?>
<div class="alert alert-warning text-center">
You have already selected the maximum of <strong>3 services</strong>.
</div>
<?php endif; ?>

<form method="POST" action="join_services.php" id="serviceForm">
<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>Select</th>
<th>Service Name</th>
<th>Location</th>
<th>Date</th>
<th>Description</th>
</tr>
</thead>
<tbody>

<?php if ($result->num_rows > 0): ?>
<?php while ($service = $result->fetch_assoc()): ?>
<tr>
<td>
<input type="checkbox"
       class="form-check-input service-check"
       name="selected_services[]"
       value="<?= $service['id'] ?>"
       <?= ($joinedCount >= 3) ? 'disabled' : '' ?>>
</td>
<td><?= htmlspecialchars($service['service_name']) ?></td>
<td><?= htmlspecialchars($service['location']) ?></td>
<td><?= htmlspecialchars($service['date']) ?></td>
<td><?= htmlspecialchars($service['description']) ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="5" class="text-center text-muted">
No available services to select
</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

<div class="text-center mt-4">
<button type="submit" class="btn btn-submit"
<?= ($joinedCount >= 3) ? 'disabled' : '' ?>>
Submit Selected Services
</button>
</div>
</form>

</div>

<!-- FOOTER -->
<footer>
  <div class="container text-center mt-3">
    <p class="mb-0" style="color: #e2a54d;">&copy; <?= date('Y') ?> DITSCF - Dar es Salaam Institute of Technology Students Christian Fellowship</p>
    <small style="color: #e2a54d;">One Family for the Gospel</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("serviceForm").addEventListener("submit", function(e){
  const checked = document.querySelectorAll(".service-check:checked");
  if (checked.length > 3) {
    e.preventDefault();
    alert("You can select a maximum of 3 services only.");
  }
});
</script>

</body>
</html>
