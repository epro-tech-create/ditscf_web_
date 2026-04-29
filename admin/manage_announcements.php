<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

/* ===== ADD / UPDATE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title']);
    $message = trim($_POST['message']);
    $id      = $_POST['id'] ?? '';

    if ($id) {
        $stmt = $conn->prepare(
            "UPDATE announcements SET title=?, message=?, updated_at=NOW() WHERE id=?"
        );
        $stmt->bind_param("ssi", $title, $message, $id);
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO announcements (title, message) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $title, $message);
    }
    $stmt->execute();
    header("Location: manage_announcements.php");
    exit();
}

/* ===== DELETE ===== */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM announcements WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: manage_announcements.php");
    exit();
}

/* ===== EDIT ===== */
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM announcements WHERE id=?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

/* ===== FETCH ===== */
$announcements = $conn->query(
    "SELECT * FROM announcements ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Announcements | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --navy: #0a3e5b;
    --gold: #e2a54d;
    --light: #efefef;
}

html, body {
    height: 100%;
    margin: 0;
    font-family: 'Lato', sans-serif;
    background: var(--light);
    display: flex;
    flex-direction: column;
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
.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 22px;
    color: #fff;
    text-decoration: none;
    font-weight: 500;
}
.sidebar a:hover {
    background: rgba(255,255,255,0.12);
    color: var(--gold);
}
.menu-header {
    color: var(--gold);
    font-weight: 700;
    margin-bottom: 10px;
}
.submenu a {
    padding-left: 45px;
    font-size: 14px;
}

/* Navbar */
.navbar {
    background: var(--navy) !important;
    z-index: 1100;
}
.navbar-brand {
    font-weight: 700;
}

/* Content */
.content {
    flex: 1;
    padding: 90px 30px 30px;
    transition: margin-left 0.3s ease;
    margin-left: 0;
}
.content.shift { margin-left: 260px; }

/* Cards & Tables */
.card, .table-responsive {
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    background: #fff;
}
.card-header {
    background: var(--navy);
    color: #fff;
    font-weight: 600;
}
.table th {
    background: var(--navy);
    color: #fff;
}

/* Buttons */
.btn-primary {
    background: var(--gold);
    border: none;
    color: #000;
}
.btn-primary:hover {
    background: #d4983f;
}

/* Footer */
footer {
    background: var(--navy);
    color: #fff;
    text-align: center;
    padding: 15px;
    font-size: 14px;
    transition: margin-left 0.3s;
}
footer.shift { margin-left: 260px; }

/* Responsive */
@media (max-width: 768px) {
    .content.shift,
    footer.shift {
        margin-left: 0;
    }
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="menu-header px-3">ADMIN MENU</div>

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
    <div class="collapse submenu" id="servicesSubmenu">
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

    <a href="manage_announcements.php" class="active">
        <i class="bi bi-megaphone-fill"></i> Announcements
    </a>

    <a href="report.php">
        <i class="bi bi-bar-chart-fill"></i> Reports
    </a>

    <a href="admin_logout.php" class="text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<!-- Navbar -->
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

<!-- Main Content -->
<div class="content" id="content">
    <div class="container-fluid">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Manage Announcements</h3>
        </div>

        <!-- Form -->
        <div class="card mb-4">
            <div class="card-header">
                <?= $edit ? 'Update Announcement' : 'Post New Announcement' ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

                    <div class="mb-3">
                        <input type="text" name="title" class="form-control"
                               placeholder="Announcement Title" required
                               value="<?= htmlspecialchars($edit['title'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="4"
                                  placeholder="Announcement Message" required><?= htmlspecialchars($edit['message'] ?? '') ?></textarea>
                    </div>

                    <div class="text-end">
                        <button class="btn btn-primary">
                            <?= $edit ? 'Update' : 'Post Announcement' ?>
                        </button>
                        <a href="manage_announcements.php" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive" style="max-height:400px; overflow-y:auto;">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $announcements->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars(substr($row['message'],0,80)) ?>...</td>
                        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                        <td class="text-center">
                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this announcement?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Footer -->
<footer id="footer">
    &copy; <?= date("Y") ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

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
