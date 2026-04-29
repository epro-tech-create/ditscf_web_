<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("UPDATE contributions SET status='rejected' WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: report.php?msg=rejected");
exit();
