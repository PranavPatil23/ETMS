<?php
$localhost="localhost";
$username="root";
$password="";
$db="task";

$con=mysqli_connect($localhost,$username,$password,$db);

if(!$con){
    echo "Connection Failed";
}

?>