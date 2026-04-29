<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

// Handle add service
if (isset($_POST['add'])) {
    $name = trim($_POST['service_name']);
    $loc = trim($_POST['location']);
    $date = $_POST['date'];
    $desc = trim($_POST['description']);

    if(empty($name) || empty($loc) || empty($date)) {
        echo "<script>alert('Please fill all required fields!');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO services (service_name, location, date, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $loc, $date, $desc);
        $stmt->execute();
        echo "<script>alert('Service Added');window.location='manage_services.php';</script>";
        exit();
    }
}

$services = $conn->query("SELECT * FROM services ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Services | DITSCF</title>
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
.sidebar a { display: flex; align-items: center; gap: 10px; padding: 12px 22px; color: #fff; text-decoration: none; font-weight: 500; }
.sidebar a:hover { background: rgba(255,255,255,0.12); color: var(--gold); }
.menu-header { color: var(--gold); font-weight: 700; margin-bottom: 10px; }
.submenu a { padding-left: 45px; font-size: 14px; }

/* Navbar */
.navbar { background: var(--navy) !important; z-index: 1100; }
.navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 700; }

/* Content */
.content { flex: 1; padding: 90px 30px 30px; transition: margin-left 0.3s ease; margin-left: 0; }
.content.shift { margin-left: 260px; }

/* Card & Table Style */
.card, .table-responsive { border-radius: 12px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); background: #fff; }
.card-header { background: var(--navy); color: #fff; font-weight: 600; }
.table th { background: var(--navy); color: #fff; }

/* Buttons */
.btn-primary { background: var(--gold); border: none; color: #000; }
.btn-primary:hover { background: #d4983f; }
.btn-success { background: #0a7d4f; border: none; color: #fff; }
.btn-success:hover { background: #065c36; }

.btn-primary {
    background: var(--gold);
    border: none;
    color: #000;
}
.btn-primary:hover {
    background: #d4983f;
}


/* Footer */
footer { background: var(--navy); color: #fff; text-align: center; padding: 15px; font-size: 14px; transition: margin-left 0.3s; }
footer.shift { margin-left: 260px; }

/* Responsive */
@media (max-width: 768px) { .content.shift, footer.shift { margin-left: 0; } }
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
    <div class="collapse submenu show" id="servicesSubmenu">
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
        <span class="text-white ms-auto">Welcome,<?= htmlspecialchars($_SESSION['admin_name']) ?></span>
    </div>
</nav>

<!-- Main Content -->
<div class="content" id="content">
    <div class="container-fluid">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Manage Services</h3>
        </div>

        <!-- Add Service Form Card -->
<div class="card mb-4">
    <div class="card-header">Add New Service</div>
    <div class="card-body">
        <form method="POST" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="service_name" class="form-control" placeholder="Service Name" required />
                </div>
                <div class="col-md-6">
                    <input type="text" name="location" class="form-control" placeholder="Location" required />
                </div>
                <div class="col-md-6">
                    <input type="date" name="date" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <textarea name="description" class="form-control" placeholder="Description" rows="2"></textarea>
                </div>
            </div>
            <div class="text-end mt-3">
                <button type="submit" name="add" class="btn btn-primary">Add Service</button>
            </div>
        </form>
    </div>
</div>


        <!-- Existing Services Table -->
        <div class="table-responsive" style="max-height:400px; overflow-y:auto;">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $services->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['service_name']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td class="text-center">
                            <a href="edit_service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                            <a href="delete_service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?');">Delete</a>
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
