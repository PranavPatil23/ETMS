<?php
include '../include/config.php';
date_default_timezone_set('Asia/Calcutta');
session_start();

if (isset($_POST['filter_atten'])) {

   // $t_title = $_POST['t_title'];
   // $t_description = $_POST['t_description'];
    $t_start_time = $_POST['begin'];
    // echo $t_start_time;exit;
    $t_end_time = $_POST['end'];
    $user_id = $_SESSION['u_id'];
    // echo $t_end_time;exit;
    //$t_user_id = $_POST['t_user_id'];

    $qry = "SELECT * FROM tb_admin INNER JOIN attendance_info ON tb_admin.user_id=attendance_info.atn_user_id WHERE
    attendance_info.atn_user_id = '$user_id' AND out_time BETWEEN '$t_start_time' AND '$t_end_time' ";
   // echo $qry; exit;
    $result = mysqli_query($con, $qry);
    // echo $result;exit;

    if ($result) {
        $attens = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $attens[] = $row;

           // echo $row['t_title'];
        }
        $_SESSION['attens'] = $attens;
        header('Location: attendanceemp_report.php');
        
    } else {
        echo "failed";
    }
}
