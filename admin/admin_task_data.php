<?php
include '../include/config.php';

if (isset($_POST['update'])) {
    $task_id=$_POST['task_id'];
    $t_title=$_POST['t_title'];
    $t_start_time=$_POST['t_start_time'];
    $t_end_time=$_POST['t_end_time'];
    $t_user_id=$_POST['t_user_id'];
    $t_description = $_POST['t_description'];
    $status = $_POST['status'];

    $qry = "UPDATE task_info SET t_title = '$t_title',t_start_time = '$t_start_time',t_end_time = '$t_end_time',t_user_id = '$t_user_id' , t_description = '$t_description', status = '$status' WHERE task_id = '$task_id'";
    $result = mysqli_query($con, $qry);
    // echo $result;exit;

    if ($result) {
        header("location:task_management.php");
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>