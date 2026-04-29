<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| Build filters dynamically
|--------------------------------------------------------------------------
*/
$conditions = [];
$params = [];
$types = "";

// Gender filter
if (!empty($_GET['gender'])) {
    $conditions[] = "gender = ?";
    $params[] = $_GET['gender'];
    $types .= "s";
}

// Role filter
if (!empty($_GET['role'])) {
    $conditions[] = "role = ?";
    $params[] = $_GET['role'];
    $types .= "s";
}

// Study status filter
if (!empty($_GET['study_status'])) {
    $conditions[] = "study_status = ?";
    $params[] = $_GET['study_status'];
    $types .= "s";
}

// Course filter
if (!empty($_GET['course'])) {
    $conditions[] = "course = ?";
    $params[] = $_GET['course'];
    $types .= "s";
}

// Year filter
if (!empty($_GET['year_of_study'])) {
    $conditions[] = "year_of_study = ?";
    $params[] = $_GET['year_of_study'];
    $types .= "s";
}

/*
|--------------------------------------------------------------------------
| Build SQL query
|--------------------------------------------------------------------------
*/
$sql = "SELECT * FROM members";

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

/*
|--------------------------------------------------------------------------
| CSV Headers
|--------------------------------------------------------------------------
*/
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=DITSCF_Members_Filtered.csv');

$output = fopen('php://output', 'w');

// CSV column headers
fputcsv($output, [
    '#',
    'Full Name',
    'Phone',
    'Gender',
    'Course',
    'Year',
    'Role',
    'Study Status',
    'Email'
]);

/*
|--------------------------------------------------------------------------
| Output rows
|--------------------------------------------------------------------------
*/
$count = 1;
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $count++,
        $row['full_name'],
        $row['phone'],
        $row['gender'],
        $row['course'],
        $row['year_of_study'],
        $row['role'],
        $row['study_status'],
        $row['email']
    ]);
}

fclose($output);
exit();
