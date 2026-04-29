<?php
include '../config/db.php';

// ================= FILTER LOGIC =================
$where = "WHERE amount > 0";
$params = [];
$types = "";

// Get filters from GET
$service_id = $_GET['service_id'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';

if (!empty($service_id)) {
    $where .= " AND service_id = ?";
    $params[] = $service_id;
    $types .= "i";
}

if (!empty($start_date) && !empty($end_date)) {
    $where .= " AND date BETWEEN ? AND ?";
    $params[] = $start_date;
    $params[] = $end_date;
    $types .= "ss";
}

// Prepare SQL
$sql = "SELECT contributions.*, members.full_name, members.phone 
        FROM contributions
        JOIN members ON contributions.member_id = members.id
        $where
        ORDER BY date DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: ".$conn->error);
}

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die("Query failed: ".$conn->error);
}

// ================= EXPORT CSV =================
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=contribution_report.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['#','Name','Phone','Amount','Date']);

$count = 1;
while($row = $result->fetch_assoc()){
    fputcsv($output, [
        $count++,
        $row['full_name'],
        $row['phone'],
        number_format($row['amount'], 2),
        $row['date']
    ]);
}

fclose($output);
exit();
