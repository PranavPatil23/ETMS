<?php
include '../include/config.php';

if(isset($_POST['delete'])){
    
    $aten_id=$_POST['aten_id'];

    $qry="DELETE from attendance_info where aten_id ='".$aten_id."'";

    $result=mysqli_query($con,$qry);

    if($result){
        header('location:attendance.php');
    
    }
    else{
        echo"<script>
        alert('data not deleted');
        </script>";
    }
}