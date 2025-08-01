<?php 

include '../include/config.php';
date_default_timezone_set('Asia/Calcutta');
session_start();
if(isset($_POST['clk_out']))
{
    $id = $_POST['id'];
    $date2 = date('Y-m-d H:i:s');

    // Update the out_time in the database
    $qry = "UPDATE attendance_info SET out_time = '$date2' WHERE aten_id='$id'";
    $result = mysqli_query($con, $qry);

    // Retrieve the in_time and out_time from the database
    $diff = "SELECT * FROM attendance_info WHERE aten_id='$id'";
    $result = mysqli_query($con, $diff);
    $row = mysqli_fetch_assoc($result);

    $in_time = $row['in_time'];
    $out_time = $row['out_time'];

    // Convert the times to DateTime objects
    $dt_in = new DateTime($in_time);
    $dt_out = new DateTime($date2);  // Use $date2 instead of $out_time

    // Calculate the time difference
    $interval = $dt_in->diff($dt_out);

    // Format the interval to get hours, minutes, and seconds in 00:00:00 format
    $formatted_interval = $interval->format('%H:%I:%S');

    // Output the formatted interval
    echo $formatted_interval;

    // Calculate the total duration in seconds
    $total_seconds = ($interval->days * 24 * 3600) + ($interval->h * 3600) + ($interval->i * 60) + $interval->s;

    // Update the total_duration in the database
    $t_time = "UPDATE attendance_info SET total_duration = '$formatted_interval', status='complete' WHERE aten_id='$id'";
    //echo $t_time;exit;
    $result = mysqli_query($con, $t_time);
    unset($_SESSION['in']);
    header('location:attendance.php');  
}
?>
