<?php
include '../include/config.php';
date_default_timezone_set('Asia/Calcutta');
session_start();

if (isset($_POST['filter_task'])) {


    $t_start_time = $_POST['begin'];

    $t_end_time = $_POST['end'];


    $qry = "SELECT * FROM tb_admin INNER JOIN task_info ON tb_admin.user_id=task_info.t_user_id  WHERE t_end_time BETWEEN '$t_start_time' and '$t_end_time' ";
   // echo $qry; exit;
    $result = mysqli_query($con, $qry);
    // echo $result;exit;

    if ($result) {
        $tasks = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $tasks[] = $row;
            
           // echo $row['t_title'];
        }
        $_SESSION['tasks'] = $tasks;
        header('Location: task_report.php');
        
    } else {
        echo "failed";
    }
}
