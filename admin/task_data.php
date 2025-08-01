<?php
include '../include/config.php';

if(isset($_POST['task'])){

    $t_title=$_POST['t_title'];
    $t_description=$_POST['t_description'];
    $t_start_time=$_POST['t_start_time'];
    $t_end_time=$_POST['t_end_time'];
    $t_user_id=$_POST['t_user_id'];
    $status;

    $qry="INSERT INTO task_info(t_title,t_description,t_start_time,t_end_time,t_user_id,status)
    VALUES('".$t_title."','".$t_description."','".$t_start_time."','".$t_end_time."','".$t_user_id."','incomplete')";

    $result=mysqli_query($con,$qry);

    if($result){
        header('location:task_management.php');

    }
    else{
        echo"failed";
    }

}

?>