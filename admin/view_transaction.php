
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include '../config/db.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT transaction_image FROM contributions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$contribution = $result->fetch_assoc();
$stmt->close();

if (!$contribution) {
    die("Contribution not found.");
}

$image = $contribution['transaction_image'];
$imagePath = "../uploads/transactions/" . $image;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transaction Proof | DITSCF</title>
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
}

body {
    background: var(--light);
    font-family: 'Lato', sans-serif;
    display: flex;
    flex-direction: column;
}

/* NAVBAR */
.navbar {
    background: var(--navy);
}

/* CONTENT */
.content {
    flex: 1;
    padding: 100px 20px 40px;
}

/* CARD */
.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 18px rgba(0,0,0,.08);
}
.card-header {
    background: var(--navy);
    color: #fff;
    font-weight: 600;
}

/* IMAGE */
.proof-img {
    max-height: 480px;
    border-radius: 12px;
    border: 3px solid var(--gold);
}

/* FOOTER */
footer {
    background: var(--navy);
    color: #fff;
    text-align: center;
    padding: 15px 10px;
    font-size: 14px;
}
/* RESPONSIVE */
@media(max-width:768px) {
    .content.shift, footer.shift {
        margin-left: 0;
    }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark fixed-top">
    <div class="container-fluid">
        <span class="navbar-brand">DITSCF Admin</span>
        <span class="text-white ms-auto">
            Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?>
        </span>
    </div>
</nav>

<!-- CONTENT -->
<div class="content">
    <div class="card mx-auto" style="max-width: 800px;">
        <div class="card-header text-center">
            <i class="bi bi-image-fill me-2"></i> Transaction Proof
        </div>

        <div class="card-body text-center">

            <?php if (!empty($image) && file_exists($imagePath)): ?>
                <img src="<?= htmlspecialchars($imagePath) ?>"
                     class="img-fluid proof-img"
                     alt="Transaction Proof">
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    No image uploaded for this contribution.
                </div>
            <?php endif; ?>

            <a href="report.php" class="btn btn-secondary mt-4">
                <i class="bi bi-arrow-left"></i> Back to Reports
            </a>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    © <?= date('Y') ?> <strong>DITSCF</strong> | ONE FAMILY FOR GOSPEL
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
