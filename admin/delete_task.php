<?php
include '../include/config.php';

if(isset($_POST['delete'])){
    
    $task_id=$_POST['task_id'];

    $qry="DELETE from task_info where task_id ='".$task_id."'";

    $result=mysqli_query($con,$qry);

    if($result){
        header('location:task_management.php');
    
    }
    else{
        echo"<script>
        alert('data not deleted');
        </script>";
    }
}