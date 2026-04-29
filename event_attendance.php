<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$member_id = $_SESSION['member_id'];

/* HANDLE RESPONSE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)$_POST['event_id'];
    $response = $_POST['response'];

    $stmt = $conn->prepare("
        INSERT INTO event_attendance (event_id, member_id, response)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE response = VALUES(response)
    ");
    $stmt->bind_param("iis", $event_id, $member_id, $response);
    $stmt->execute();
}

/* FETCH ACTIVE EVENTS */
$events = $conn->query("
    SELECT * FROM events
    WHERE status = 'active'
    AND attendance_deadline >= CURDATE()
    ORDER BY event_date ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Attendance | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root{
    --navy:#0a3e5b;
    --gold:#e2a54d;
    --bg:#efefef;
}

body{
    font-family:'Lato', sans-serif;
    background:var(--bg);
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* NAVBAR */
.navbar{
    background:var(--navy);
}
.navbar-brand{
    font-family:'Montserrat', sans-serif;
    font-weight:700;
}
.nav-link{
    color:#fff !important;
}
.nav-link:hover{
    color:var(--gold) !important;
}

/* CONTENT */
.content-wrapper{
    flex:1;
}
.attendance-wrapper{
    max-width:900px;
    margin:auto;
}
.event-card{
    border-radius:16px;
    box-shadow:0 6px 16px rgba(0,0,0,.08);
}
.event-img{
    height:220px;
    object-fit:cover;
}
.card-title{
    font-weight:700;
    color:var(--navy);
}

/* BUTTONS */
.btn-yes{
    background:#28a745;
    color:#fff;
    font-weight:600;
}
.btn-no{
    background:#dc3545;
    color:#fff;
    font-weight:600;
}

/* FOOTER */
footer{
    background:var(--navy);
    color:var(--gold);
    text-align:center;
    padding:20px 0;
    margin-top:auto;
}

/* MOBILE */
@media(max-width:576px){
    .event-img{height:180px;}
    .attendance-wrapper{padding:0 10px;}
    .btn-yes,.btn-no{font-size:14px;padding:10px;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand d-flex align-items-center" href="home.php">
<img src="images/logo.jpg" class="me-2 rounded-circle" width="50" height="50">
Mission Iringa
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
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

<!-- CONTENT -->
<div class="content-wrapper container my-4">

<h4 class="text-center mb-4" style="color:var(--navy);">
<i class="fa-solid fa-calendar-check"></i>
Event Attendance Confirmation
</h4>

<div class="attendance-wrapper">
<div class="row justify-content-center">

<?php while($e = $events->fetch_assoc()): ?>

<?php
$check = $conn->prepare("
    SELECT response FROM event_attendance
    WHERE event_id=? AND member_id=?
");
$check->bind_param("ii", $e['id'], $member_id);
$check->execute();

$check->bind_result($response);
$check->fetch();

$res = $response ? ['response' => $response] : null;

$check->close();
?>

<div class="col-lg-6 col-md-8 col-sm-12 mb-4">
<div class="card event-card">

<?php if(!empty($e['image'])): ?>
<img src="uploads/events/<?= htmlspecialchars($e['image']) ?>" class="card-img-top event-img">
<?php endif; ?>

<div class="card-body text-center">

<h5 class="card-title"><?= htmlspecialchars($e['title']) ?></h5>

<p><i class="fa fa-calendar"></i>
<?= date('d M Y', strtotime($e['event_date'])) ?>
</p>

<p><i class="fa fa-location-dot"></i>
<?= htmlspecialchars($e['location']) ?>
</p>

<p class="text-muted">
Deadline: <?= date('d M Y', strtotime($e['attendance_deadline'])) ?>
</p>

<?php if($res): ?>
<div class="alert alert-info">
You responded:
<strong><?= strtoupper($res['response']) ?></strong>
</div>
<?php else: ?>
<form method="POST">
<input type="hidden" name="event_id" value="<?= $e['id'] ?>">
<div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
<button name="response" value="yes" class="btn btn-yes w-50">
<i class="fa fa-check"></i> Attend
</button>
<button name="response" value="no" class="btn btn-no w-50">
<i class="fa fa-xmark"></i> Not Attend
</button>
</div>
</form>
<?php endif; ?>

</div>
</div>
</div>

<?php endwhile; ?>

<?php if($events->num_rows == 0): ?>
<div class="alert alert-warning text-center">
No active events available at the moment.
</div>
<?php endif; ?>

</div>
</div>
</div>

<!-- FOOTER -->
<footer>
  <div class="text-center mt-3 big" style="color: #e2a54d;">
    <p class="mb-0">&copy; <?= date('Y') ?> DITSCF - Dar es Salaam Institute of Technology Students Christian Fellowship</p>
    <small>One Family for the Gospel</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
