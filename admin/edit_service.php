<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

/* ===== Validate ID ===== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_services.php");
    exit();
}

$service_id = (int)$_GET['id'];

/* ===== Fetch Service ===== */
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    header("Location: manage_services.php");
    exit();
}

/* ===== Update Logic ===== */
if (isset($_POST['update'])) {
    $name = $_POST['service_name'];
    $loc  = $_POST['location'];
    $date = $_POST['date'];
    $desc = $_POST['description'];

    $update = $conn->prepare("UPDATE services SET service_name=?, location=?, date=?, description=? WHERE id=?");
    $update->bind_param("ssssi", $name, $loc, $date, $desc, $service_id);
    $update->execute();

    header("Location: manage_services.php?msg=updated");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Service | DITSCF</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --navy:#0a3e5b;
    --gold:#e2a54d;
    --light:#efefef;
}

html, body{
    height:100%;
}

body{
    background:var(--light);
    font-family:'Lato', sans-serif;
    display:flex;
    flex-direction:column;
    margin:0;
}

/* ===== NAVBAR ===== */
.navbar{
    background:var(--navy);
}
.navbar-brand{
    font-weight:700;
}

/* ===== CONTENT ===== */
.content{
    flex:1;
    padding:100px 20px 30px;
}

/* ===== CARD ===== */
.edit-card{
    max-width:800px;
    margin:auto;
    border:none;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
}

.edit-card .card-header{
    background:var(--navy);
    color:#fff;
    font-size:20px;
    font-weight:700;
    text-align:center;
}

.form-label{
    font-weight:600;
}

.form-control, textarea{
    border-radius:10px;
    padding:10px;
}

/* ===== BUTTONS ===== */
.btn-primary{
    background:var(--gold);
    border:none;
    color:#000;
    font-weight:600;
}
.btn-primary:hover{
    background:#d4983f;
}

.btn-secondary{
    font-weight:600;
}

/* ===== FOOTER ===== */
footer{
    background:var(--navy);
    color:#fff;
    text-align:center;
    padding:15px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark fixed-top">
    <div class="container-fluid">
        <span class="navbar-brand">DITSCF Admin Dashboard</span>
        <a href="manage_services.php" class="btn btn-outline-light btn-sm">← Back to Services</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="content">
    <div class="card edit-card">
        <div class="card-header">Edit Service</div>
        <div class="card-body p-4">

            <form method="POST">
                <div class="row g-3">

                    <div class="col-md-12">
                        <label class="form-label">Service Name</label>
                        <input type="text" name="service_name" class="form-control" required
                               value="<?= htmlspecialchars($service['service_name']) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" required
                               value="<?= htmlspecialchars($service['location']) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Service Date</label>
                        <input type="date" name="date" class="form-control" required
                               value="<?= htmlspecialchars($service['date']) ?>">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars($service['description']) ?></textarea>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" name="update" class="btn btn-primary w-100">
                        💾 Update Service
                    </button>
                    <a href="manage_services.php" class="btn btn-secondary w-100">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    © <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

</body>
</html>
