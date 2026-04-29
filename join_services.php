<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$member_id = $_SESSION['member_id'];
$selected = $_POST['selected_services'] ?? [];

if (empty($selected)) {
    header("Location: services.php");
    exit();
}

/* Count already joined */
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM service_members
    WHERE member_id = ?
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$currentCount = $stmt->get_result()->fetch_assoc()['total'];

$remaining = 3 - $currentCount;

if ($remaining <= 0) {
    die("Service limit reached");
}

/* Insert services */
$insert = $conn->prepare("
    INSERT IGNORE INTO service_members (member_id, service_id)
    VALUES (?, ?)
");

$added = 0;
foreach ($selected as $service_id) {
    if ($added >= $remaining) break;

    $service_id = (int)$service_id;
    $insert->bind_param("ii", $member_id, $service_id);
    $insert->execute();
    $added++;
}

/* Redirect (admin sees immediately) */
header("Location: services.php");
exit();
