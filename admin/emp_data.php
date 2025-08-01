<?php
include '../include/config.php';

if(isset($_POST['addemp'])){

    $fullname=$_POST['fullname'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $position=$_POST['position'];
    $password=$_POST['password'];
    $enc_password=md5($password);
    $user_role=$_POST['user_role'];

    $qry="INSERT INTO tb_admin(fullname,username,email,position,password,user_role)
    VALUES('".$fullname."','".$username."','".$email."','".$position."','".$enc_password."',2)";

    $result=mysqli_query($con,$qry);

    if($result){
        header('location:manage_emp.php');

    }
    else{
        echo"emp add failed";
    }

}

?>