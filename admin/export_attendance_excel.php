<?php
include '../config/db.php';

$event_id = (int)$_GET['event_id'];

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=attendance.xls");

echo "Name\tPhone\tResponse\n";

$stmt = $conn->prepare("
    SELECT m.full_name, m.phone, ea.response
    FROM event_attendance ea
    JOIN members m ON ea.member_id = m.id
    WHERE ea.event_id = ?
");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$res = $stmt->get_result();

while($row = $res->fetch_assoc()){
    echo "{$row['full_name']}\t{$row['phone']}\t{$row['response']}\n";
}
