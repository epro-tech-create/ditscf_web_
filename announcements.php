<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

/* ==========================
   PAGINATION SETTINGS
========================== */
$limit = 6;
$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

/* ==========================
   TOTAL COUNT
========================== */
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM announcements");
$totalRow = $totalResult->fetch_assoc();
$totalAnnouncements = $totalRow['total'];
$totalPages = ceil($totalAnnouncements / $limit);

/* ==========================
   FETCH ANNOUNCEMENTS
========================== */
$announcements = [];
$result = $conn->query(
    "SELECT id, title, message, created_at 
     FROM announcements 
     ORDER BY created_at DESC
     LIMIT $limit OFFSET $offset"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}

/* ==========================
   NEW BADGE DAYS
========================== */
$newDays = 7;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Announcements | Mission Iringa</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
  --navy: #0a3e5b;
  --gold: #e2a54d;
  --light-blue: #92d8ff;
  --dark: #191919;
  --light: #efefef;
}

body {
  font-family: 'Lato', sans-serif;
  background-color: var(--light);
  color: var(--dark);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

h1, h2 {
  font-family: 'Montserrat', sans-serif;
  color: var(--navy);
}

/* NAVBAR */
.navbar {
  background-color: var(--navy);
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
  color: var(--gold) !important;
}

/* ANNOUNCEMENT CARD */
.announcement-card {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  border-top: 5px solid var(--gold);
  height: 100%;
}

.announcement-title {
  font-weight: 700;
  font-size: 1.1rem;
  color: var(--navy);
}

.announcement-date {
  font-size: 0.85rem;
  color: #777;
}

/* NEW BADGE */
.badge-new {
  background-color: var(--gold);
  color: #fff;
  font-size: 0.7rem;
  padding: 4px 8px;
  border-radius: 6px;
  margin-left: 6px;
}

/* FOOTER */
footer {
  background-color: var(--navy);
  color: #fff;
  text-align: center;
  padding: 20px 0;
  margin-top: auto;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="home.php">
      <img src="images/logo.jpg" class="navbar-logo">
      Mission Iringa
    </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home.php"><i class="fa-solid fa-house me-1"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php"><i class="fa-solid fa-church me-1"></i> Services</a></li>
        <li class="nav-item"><a class="nav-link" href="contribute.php"><i class="fa-solid fa-hand-holding-heart me-1"></i> Contribute</a></li>
        <li class="nav-item"><a class="nav-link" href="contributions_list.php"><i class="fa-solid fa-file-invoice-dollar me-1"></i> My Contributions</a></li>
        <li class="nav-item"><a class="nav-link" href="event_attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="fa-solid fa-bullhorn me-1"></i> Announcements</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="member_profile.php"><i class="fa-solid fa-user-pen me-1"></i> Profile</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="flex-fill">

<div class="container text-center mb-4">
  <h2>Announcements</h2>
  <p class="text-muted">Latest updates from Mission Iringa</p>
</div>

<div class="container mb-5">
  <div class="row g-4">

<?php foreach ($announcements as $a): 
    $isNew = (time() - strtotime($a['created_at'])) <= ($newDays * 86400);
?>
  <div class="col-lg-4 col-md-6">
    <div class="announcement-card">
      <div class="announcement-title mb-2">
        <?= htmlspecialchars($a['title']) ?>
        <?php if ($isNew): ?>
          <span class="badge-new">NEW</span>
        <?php endif; ?>
      </div>

      <div class="announcement-date mb-3">
        <?= date('d M Y', strtotime($a['created_at'])) ?>
      </div>

      <button class="btn btn-sm btn-warning"
        data-bs-toggle="modal"
        data-bs-target="#announcementModal<?= $a['id'] ?>">
        Read More
      </button>
    </div>
  </div>

  <!-- MODAL -->
  <div class="modal fade" id="announcementModal<?= $a['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?= htmlspecialchars($a['title']) ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?= nl2br(htmlspecialchars($a['message'])) ?>
        </div>
        <div class="modal-footer">
          <small class="text-muted">
            Posted on <?= date('d M Y', strtotime($a['created_at'])) ?>
          </small>
        </div>
      </div>
    </div>
  </div>

<?php endforeach; ?>

  </div>

  <!-- PAGINATION -->
  <?php if ($totalPages > 1): ?>
  <nav class="mt-4">
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>

</div>
</main>

<footer>
  <div class="text-center mt-3 big" style="color: #e2a54d;">
    <p class="mb-0">&copy; <?= date('Y') ?> DITSCF - Dar es Salaam Institute of Technology Students Christian Fellowship</p>
    <small>One Family for the Gospel</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmLogout() {
  if (confirm("Are you sure you want to logout?")) {
    window.location.href = "logout.php";
  }
}
</script>
</body>
</html>
