<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../config/db.php';

$data = $conn->query("
    SELECT 
        m.full_name,
        m.phone,
        ms.title,
        ms.mission_date,
        a.attended_at
    FROM attendance a
    JOIN members m ON a.member_id = m.id
    JOIN missions ms ON a.mission_id = ms.id
    ORDER BY ms.mission_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3 class="mb-4">Mission Attendance Report</h3>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Name</th>
<th>Phone</th>
<th>Mission</th>
<th>Mission Date</th>
<th>Attended At</th>
</tr>
</thead>
<tbody>

<?php $i=1; while($row = $data->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['full_name']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= $row['mission_date'] ?></td>
<td><?= $row['attended_at'] ?></td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</body>
</html>
