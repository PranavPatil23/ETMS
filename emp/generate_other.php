<?php
require_once '../tcpdf/tcpdf.php';
session_start();

// Retrieve heading from the session
$heading = isset($_SESSION['heading']) ? $_SESSION['heading'] : 'Task Report';
$tasks = isset($_SESSION['tasks']) ? $_SESSION['tasks'] : [];

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle($heading);
$pdf->SetSubject('Task Report');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// Set default header data
$pdf->SetHeaderData('', 0, $heading . ' - ' . date('Y-m-d'), '');

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 12);

// Create HTML content
$html = '<h2>' . $heading . '</h2>
<table border="1" cellpadding="4">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>User ID</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>';
foreach ($tasks as $task) {
    $html .= '<tr>
        <td>' . $task['task_id'] . '</td>
        <td>' . $task['t_title'] . '</td>
        <td>' . $task['t_user_id'] . '</td>
        <td>' . $task['t_start_time'] . '</td>
        <td>' . $task['t_end_time'] . '</td>
        <td>' . $task['status'] . '</td>
    </tr>';
}
$html .= '</tbody></table>';

// Output HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF document
$pdf->Output('task_report.pdf', 'I');
?>
