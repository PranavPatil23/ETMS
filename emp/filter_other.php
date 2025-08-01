<?php
include '../include/config.php';
date_default_timezone_set('Asia/Calcutta');
session_start();

if (isset($_POST['filter_task'])) {
    // Get the selected report type from the form
    $report_type = $_POST['report_type'];
    $user_id = $_SESSION['u_id'];

    // Initialize the query base
    $qry = "SELECT tb_admin.*, task_info.* FROM tb_admin 
            INNER JOIN task_info ON tb_admin.user_id = task_info.t_user_id 
            WHERE task_info.t_user_id = ? ";

    // Prepare the query
    if ($report_type == 'complete') {
        $qry .= " AND task_info.status = 'complete'";
    } elseif ($report_type == 'incomplete') {
        $qry .= " AND task_info.status = 'incomplete'";
    } elseif ($report_type == 'Inprogress') {
        $qry .= " AND task_info.status = 'Inprogress'";
    }

    // Prepare the statement
    if ($stmt = mysqli_prepare($con, $qry)) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, 'i', $user_id);

        // Execute the statement
        mysqli_stmt_execute($stmt);

        // Get the result
        $result = mysqli_stmt_get_result($stmt);

        if ($result) {
            $tasks = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $tasks[] = $row;
            }
            // Store the result in a session and redirect to the report display page
            $_SESSION['tasks'] = $tasks;
            $_SESSION['report_type'] = $report_type; // Save the report type in session
            header('Location: otheremp_reports.php');
            exit();
        } else {
            echo "Query failed: " . mysqli_error($con);
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Preparation of statement failed: " . mysqli_error($con);
    }
}
?>
