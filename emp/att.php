<?php 

include '../include/config.php';
session_start();
date_default_timezone_set('Asia/Calcutta');

if(isset($_POST['clk_in']))
{
    $id= $_POST['id'];
    $date1 = date('Y-m-d H:i:s');
    // $dt = new DateTime(($date1));
    // $d1=$dt->format("h:i:s");
    // echo $d1;exit;
    $qry = "insert into attendance_info(atn_user_id,in_time,status) VALUES ('".$id."','".$date1."','pending')";
    $result = mysqli_query($con,$qry);
    
    $_SESSION['in']='1';
    header('location:emp_attendance.php');  
}


?>