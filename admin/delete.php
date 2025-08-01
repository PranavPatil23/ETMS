<?php
include '../include/config.php';

if(isset($_POST['delete'])){
    
    $user_id=$_POST['user_id'];

    $qry="DELETE from tb_admin where user_id ='".$user_id."'";

    $result=mysqli_query($con,$qry);

    if($result){
        header('location:manage_emp.php');
    
    }
    else{
        echo"<script>
        alert('data not deleted');
        </script>";
    }
}

// $id = $_GET['id'];

// echo $id;
// $qry="DELETE from tb_admin where user_id ='".$id."'";

//     $result=mysqli_query($con,$qry);

//     if($result){
//         header('location:manage_emp.php');
    
//     }
//     else{
//         echo"<script>
//         alert('data not deleted');
//         </script>";
//     }

?>