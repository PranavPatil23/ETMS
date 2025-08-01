<?php
include '../include/config.php';

if (isset($_POST['update'])) {
    $task_id=$_POST['task_id'];
    $t_description = $_POST['t_description'];
    $status = $_POST['status'];

    $qry = "UPDATE task_info SET t_description = '$t_description', status = '$status' WHERE task_id = '$task_id'";
    $result = mysqli_query($con, $qry);
    // echo $result;exit;

    if ($result) {
        header("location:task_manage.php");
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>