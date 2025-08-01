<?php
include '../include/config.php';
date_default_timezone_set('Asia/Calcutta');
session_start();

if (isset($_POST['filter_task'])) {
    // Get the selected report type from the form
    $report_type = $_POST['report_type'];

    // Initialize the query based on the selected report type
    $qry = "SELECT * FROM tb_admin INNER JOIN task_info ON tb_admin.user_id=task_info.t_user_id";

    if ($report_type == 'complete') {
        $qry .= " WHERE status = 'complete'";
    } elseif ($report_type == 'incomplete') {
        $qry .= " WHERE status = 'incomplete'";
    } elseif ($report_type == 'Inprogress') {
        $qry .= " WHERE status = 'Inprogress'";
    }

    // Execute the query
    $result = mysqli_query($con, $qry);

    if ($result) {
        $tasks = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $tasks[] = $row;
        }
        // Store the result in a session and redirect to the report display page
        $_SESSION['tasks'] = $tasks;
        $_SESSION['report_type'] = $report_type; // Save the report type in session
        header('Location: other_reports.php');
        exit();
    } else {
        echo "Query failed: " . mysqli_error($con);
    }
}
?>
