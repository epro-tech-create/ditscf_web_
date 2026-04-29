<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include '../config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_members.php");
    exit();
}

$id = (int)$_GET['id'];

// Optional: You can add extra security like CSRF token here

$stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: manage_members.php?msg=Member deleted successfully");
    exit();
} else {
    // Redirect with error message or handle error as needed
    header("Location: manage_members.php?error=Failed to delete member");
    exit();
}
