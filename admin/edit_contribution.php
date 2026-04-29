<?php
include '../config/db.php';

if (!isset($_GET['id'])) {
    die("No contribution ID provided.");
}
$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("UPDATE contributions SET amount = ?, date = ? WHERE id = ?");
    $stmt->bind_param("dsi", $amount, $date, $id);

    if ($stmt->execute()) {
        header("Location: report.php?msg=updated");
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM contributions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$contribution = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Contribution | DITSCF</title>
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

/* ================= NAVBAR ================= */
.navbar{
    background:var(--navy);
}
.navbar-brand{
    font-weight:700;
    letter-spacing:.5px;
}

/* ================= CONTENT ================= */
.content{
    flex:1;
    padding:100px 20px 30px;
}

/* ================= CARD ================= */
.edit-card{
    max-width:600px;
    margin:auto;
    border:none;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
}

.edit-card .card-header{
    background:var(--navy);
    color:#fff;
    text-align:center;
    font-size:20px;
    font-weight:700;
}

.form-label{
    font-weight:600;
    color:#333;
}

.form-control{
    border-radius:10px;
    padding:10px;
}

/* ================= BUTTONS ================= */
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

/* ================= FOOTER ================= */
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
        <a href="report.php" class="btn btn-outline-light btn-sm">← Back to Reports</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="content">
    <div class="card edit-card">
        <div class="card-header">
            Edit Contribution
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Amount (TZS)</label>
                    <input type="number" step="0.01" name="amount"
                           class="form-control"
                           value="<?= htmlspecialchars($contribution['amount']) ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Date</label>
                    <input type="date" name="date"
                           class="form-control"
                           value="<?= htmlspecialchars($contribution['date']) ?>" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        💾 Update Contribution
                    </button>
                    <a href="report.php" class="btn btn-secondary w-100">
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
