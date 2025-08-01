<?php
include '../include/config.php';
date_default_timezone_set('Asia/Calcutta');
session_start();

// Check if filter button was clicked
if (isset($_POST['filter_task'])) {
    $t_start_time = $_POST['begin'];
    $t_end_time = $_POST['end'];
    $user_id = $_SESSION['u_id']; // Current user's session ID

    // SQL query to fetch tasks for the logged-in user and within the date range
    $qry = "SELECT * FROM tb_admin 
            INNER JOIN task_info ON tb_admin.user_id = task_info.t_user_id
            WHERE task_info.t_user_id = '$user_id' 
            AND task_info.t_end_time BETWEEN '$t_start_time' AND '$t_end_time'";

    $result = mysqli_query($con, $qry);

    if ($result) {
        $tasks = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $tasks[] = $row;
        }
        $_SESSION['tasks'] = $tasks; // Store filtered tasks in session
        header('Location: taskemp_report.php'); // Redirect to report page
        exit();
    } else {
        echo "Error fetching tasks: " . mysqli_error($con);
    }
}
?>
