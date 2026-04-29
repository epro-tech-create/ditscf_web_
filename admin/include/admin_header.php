<?php
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $pageTitle ?? 'Admin Panel' ?> | DITSCF</title>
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

html,body{height:100%}

body{
  font-family:'Lato',sans-serif;
  background:var(--light);
  display:flex;
  flex-direction:column;
  margin:0;
}

/* NAVBAR */
.navbar{
  background:var(--navy);
  z-index:1100;
}

.navbar-brand{
  font-family:'Montserrat',sans-serif;
  font-weight:700;
}

/* SIDEBAR */
.sidebar{
  position:fixed;
  top:0;
  left:0;
  width:260px;
  height:100%;
  background:var(--navy);
  padding-top:80px;
  transform:translateX(-260px); /* hidden by default */
  transition:.3s;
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

.sidebar a:hover,
.sidebar a.active{
  background:rgba(255,255,255,.15);
  color:var(--gold);
}

.menu-header{
  color:var(--gold);
  font-weight:700;
  padding:10px 22px;
}

.submenu a{
  padding-left:45px;
  font-size:14px;
}

.sidebar-home{
  background:rgba(255,255,255,.15);
  color:var(--gold);
  font-weight:700;
}

/* CONTENT */
.content{
  flex:1;
  padding:30px;
  margin-top:70px;
}

/* FOOTER */
footer{
  background:var(--navy);
  color:#fff;
  text-align:center;
  padding:15px;
  font-size:14px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

  <a href="admin_dashboard.php" class="sidebar-home">
    <i class="bi bi-house-door-fill"></i> Dashboard
  </a>

  <div class="menu-header">ADMIN MENU</div>

  <a href="#membersMenu" data-bs-toggle="collapse">
    <i class="bi bi-people-fill"></i> Manage Members
    <i class="bi bi-caret-down-fill ms-auto"></i>
  </a>
  <div class="collapse submenu" id="membersMenu">
    <a href="manage_members.php">View Members</a>
    <a href="add_member.php">Add Member</a>
  </div>

  <a href="#servicesMenu" data-bs-toggle="collapse">
    <i class="bi bi-gear-fill"></i> Manage Services
    <i class="bi bi-caret-down-fill ms-auto"></i>
  </a>
  <div class="collapse submenu" id="servicesMenu">
    <a href="manage_services.php">View Services</a>
  </div>

  <a href="add_contribution.php">
    <i class="bi bi-cash-stack"></i> Add Contribution
  </a>

  <a href="report.php">
    <i class="bi bi-bar-chart-fill"></i> Reports
  </a>

  <a href="admin_logout.php" class="text-danger">
    <i class="bi bi-box-arrow-right"></i> Logout
  </a>

</aside>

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

<main class="content">
