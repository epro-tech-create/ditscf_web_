<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../vendor/autoload.php';
include '../config/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/* ---------------- FILTERS (same as manage_members.php) ---------------- */
$filters = [
    'gender' => '',
    'role' => '',
    'study_status' => '',
    'level' => '',
    'year_of_study' => '',
    'course' => ''
];

foreach ($filters as $key => &$value) {
    if (!empty($_GET[$key])) {
        $value = $_GET[$key];
    }
}

/* ---------------- BUILD QUERY ---------------- */
$query = "SELECT 
            full_name, gender, phone, course, year_of_study,
            level, study_status, role, email
          FROM members WHERE 1=1";

$params = [];
$types  = '';

foreach ($filters as $key => $value) {
    if ($value !== '') {
        $query .= " AND $key = ?";
        $params[] = $value;
        $types   .= 's';
    }
}

$query .= " ORDER BY full_name ASC";

$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

/* ---------------- HTML FOR PDF ---------------- */
$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
    h2, h3 { text-align: center; margin: 5px 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #333; padding: 5px; }
    th { background: #0a3e5b; color: #fff; }
</style>
</head>
<body>

<h2>DITSCF MEMBERS REPORT</h2>
<h3>ONE FAMILY FOR GOSPEL</h3>

<table>
<thead>
<tr>
    <th>#</th>
    <th>Full Name</th>
    <th>Gender</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Year</th>
    <th>Level</th>
    <th>Status</th>
    <th>Role</th>
    <th>Email</th>
</tr>
</thead>
<tbody>
';

$i = 1;
while ($row = $result->fetch_assoc()) {
    $html .= '
    <tr>
        <td>'.$i++.'</td>
        <td>'.htmlspecialchars($row['full_name']).'</td>
        <td>'.htmlspecialchars($row['gender']).'</td>
        <td>'.htmlspecialchars($row['phone']).'</td>
        <td>'.htmlspecialchars($row['course']).'</td>
        <td>'.htmlspecialchars($row['year_of_study']).'</td>
        <td>'.htmlspecialchars($row['level']).'</td>
        <td>'.htmlspecialchars($row['study_status']).'</td>
        <td>'.htmlspecialchars($row['role']).'</td>
        <td>'.htmlspecialchars($row['email']).'</td>
    </tr>
    ';
}

$html .= '
</tbody>
</table>

<p style="margin-top:10px;text-align:right;">
    Generated on: '.date('d M Y').'
</p>

</body>
</html>
';

/* ---------------- DOMPDF OPTIONS ---------------- */
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

/* ---------------- GENERATE PDF ---------------- */
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

/* ---------------- OUTPUT ---------------- */
$dompdf->stream("DITSCF_Members_Report.pdf", ["Attachment" => true]);
