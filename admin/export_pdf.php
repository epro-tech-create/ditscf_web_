<?php
session_start();
require_once '../vendor/autoload.php';
include '../config/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// ================= FILTER LOGIC =================
$where = "WHERE amount > 0";
$params = [];
$types = "";

// Check if filter params exist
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

// ================= BUILD HTML =================
$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 50px 50px; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .header { text-align: center; margin-bottom: 15px; }
    h2, h3 { margin: 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #333; padding: 6px; text-align: left; }
    th { background: #0a3e5b; color: #fff; }
    .footer { margin-top: 10px; text-align: right; font-size: 11px; }
</style>
</head>
<body>
<div class="header">
    <h2>DITSCF CONTRIBUTION REPORT</h2>
    <h3>ONE FAMILY FOR GOSPEL</h3>
</div>
<table>
<thead>
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Amount</th>
    <th>Date</th>
</tr>
</thead>
<tbody>
';

$count = 1;
while($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>'.$count++.'</td>
        <td>'.htmlspecialchars($row['full_name']).'</td>
        <td>'.htmlspecialchars($row['phone']).'</td>
        <td>'.number_format($row['amount'],2).'</td>
        <td>'.htmlspecialchars($row['date']).'</td>
    </tr>';
}

$html .= '
</tbody>
</table>
<div class="footer">
    Generated on: '.date('d M Y').'
</div>
</body>
</html>
';

// DOMPDF options
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("DITSCF_Contribution_Report.pdf", ["Attachment" => true]);
exit;
