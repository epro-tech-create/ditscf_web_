<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    exit('Unauthorized');
}

require_once '../vendor/autoload.php';
include '../config/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$event_id = (int)($_GET['event_id'] ?? 0);

/* ===== GET EVENT NAME ===== */
$eventStmt = $conn->prepare("SELECT title FROM events WHERE id = ?");
$eventStmt->bind_param("i", $event_id);
$eventStmt->execute();
$event = $eventStmt->get_result()->fetch_assoc();
$eventName = $event['title'] ?? 'Unknown Event';

/* ===== GET TOTAL ATTENDEES ===== */
$countStmt = $conn->prepare("
    SELECT COUNT(*) AS total 
    FROM event_attendance 
    WHERE event_id = ? AND response = 'yes'
");
$countStmt->bind_param("i", $event_id);
$countStmt->execute();
$totalAttendees = $countStmt->get_result()->fetch_assoc()['total'] ?? 0;

/* ===== PDF HTML ===== */
$html = '
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
        color: #333;
    }

    .header {
        background: #0a3e5b;
        color: #ffffff;
        padding: 18px;
        text-align: center;
    }

    .header h2 {
        margin: 0;
        font-size: 20px;
        letter-spacing: 0.5px;
    }

    .event-name {
        font-size: 14px;
        margin-top: 6px;
        color: #e2a54d;
        font-weight: bold;
    }

    .sub-info {
        text-align: center;
        margin: 12px 0 18px;
        font-size: 13px;
        color: #555;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        background: #198754;
        color: #fff;
        border-radius: 12px;
        font-size: 11px;
        margin-left: 6px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #0a3e5b;
        color: #ffffff;
        padding: 8px;
        font-size: 12px;
        text-align: left;
    }

    td {
        padding: 7px;
        border-bottom: 1px solid #ddd;
        font-size: 12px;
    }

    tr:nth-child(even) {
        background: #f4f6f8;
    }

    .response-yes {
        color: #198754;
        font-weight: bold;
    }

    .response-no {
        color: #dc3545;
        font-weight: bold;
    }

    .footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 11px;
        color: #666;
        padding: 8px 0;
        border-top: 1px solid #ccc;
    }
</style>

<div class="header">
    <h2>DITSCF EVENT ATTENDANCE REPORT</h2>
    <div class="event-name">'.htmlspecialchars($eventName).'</div>
</div>

<div class="sub-info">
    Total Attendees: <span class="badge">'.$totalAttendees.'</span> <br>
    Generated on '.date('d M Y').'
</div>

<table>
    <thead>
        <tr>
            <th width="6%">#</th>
            <th width="40%">Member Name</th>
            <th width="24%">Phone</th>
            <th width="30%">Response</th>
        </tr>
    </thead>
    <tbody>
';

/* ===== DATA ===== */
$stmt = $conn->prepare("
    SELECT m.full_name, m.phone, ea.response
    FROM event_attendance ea
    JOIN members m ON ea.member_id = m.id
    WHERE ea.event_id = ?
    ORDER BY m.full_name ASC
");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$res = $stmt->get_result();

$i = 1;
while ($row = $res->fetch_assoc()) {
    $responseClass = ($row['response'] === 'yes') ? 'response-yes' : 'response-no';

    $html .= '
        <tr>
            <td>'.$i++.'</td>
            <td>'.htmlspecialchars($row['full_name']).'</td>
            <td>'.htmlspecialchars($row['phone']).'</td>
            <td class="'.$responseClass.'">'.strtoupper($row['response']).'</td>
        </tr>
    ';
}

$html .= '
    </tbody>
</table>

<div class="footer">
    &copy; '.date('Y').' DITSCF | ONE FAMILY FOR GOSPEL
</div>
';

/* ===== DOMPDF ===== */
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('attendance_report.pdf', ['Attachment' => true]);
