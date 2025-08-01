<?php
// Include TCPDF library (use the appropriate path based on your setup)
// require_once 'vendor/autoload.php'; // if using Composer
// or
require_once '../tcpdf/tcpdf.php'; // if downloaded manually

session_start();

if (!isset($_SESSION['attens']) || empty($_SESSION['attens'])) {
    // echo "No tasks to display.";
    // exit;
}

$attens = $_SESSION['attens'];

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Attendance Report');
$pdf->SetSubject('Attendance Report');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// Set default header data
$pdf->SetHeaderData('', 0, 'Attendance Report - ' . date('Y-m-d'), '');

// Set header and footer fonts
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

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
$html = '<h2>Attendance Report</h2>
<table border="1" cellpadding="4">
    <thead>
        <tr>
            <th>Sr.no</th>
            <th>Name</th>
            <th>In Time</th>
            <th>Out Time</th>
            <th>Total Duration</th>
        </tr>
    </thead>
    <tbody>';
foreach ($attens as $atten) {
    $html .= '<tr>
        <td>' . $atten['aten_id'] . '</td>
        <td>' . $atten['atn_user_id'] . '</td>
        <td>' . $atten['in_time'] . '</td>
        <td>' . $atten['out_time'] . '</td>
        <td>' . $atten['total_duration'] . '</td>
    </tr>';
}
$html .= '</tbody></table>';

// Output HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF document
$pdf->Output('attendance_report.pdf', 'I');

?>
