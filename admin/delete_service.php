<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include '../config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid service ID'); window.location='manage_services.php';</script>";
    exit();
}

$service_id = $_GET['id'];

// Confirm service exists
$check = $conn->prepare("SELECT id FROM services WHERE id = ?");
$check->bind_param("i", $service_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Service not found'); window.location='manage_services.php';</script>";
    exit();
}

// Delete service
$delete = $conn->prepare("DELETE FROM services WHERE id = ?");
$delete->bind_param("i", $service_id);
$delete->execute();

echo "<script>alert('Service deleted successfully'); window.location='manage_services.php';</script>";
exit();
?>
