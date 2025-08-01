<?php
include './include/config.php';
session_start();
if(isset($_POST['login'])){
    //$email=$_POST['email'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    $enc_password=md5($password);

    $qry="SELECT * FROM tb_admin where email ='$username' or username='$username' and password ='$enc_password'";
    //echo $qry; exit;
    $result=mysqli_query($con,$qry);
    $row=mysqli_fetch_assoc($result);

    if($row['user_role']==1){
        $_SESSION['u_id']=$row['user_id'];
        $_SESSION['u_name']=$row['username'];
        $_SESSION['u_email']=$row['email'];
        header('location:./admin/admin_dashboard.php');

    }elseif($row['user_role']==2){
        $_SESSION['u_id']=$row['user_id'];
        $_SESSION['u_name']=$row['username'];
        $_SESSION['u_email']=$row['email'];
        header('location:./emp/emp_dashboard.php');
    }else{
      
        header('location:index.php');
        echo "<script>alert('Invalid Username or Password')</script>";
    }

}

?>