<?php 
// include '../include/config.php';

// if (isset($_POST['update'])) {
//     $user_id=$_POST['user_id'];
//     $fullname=$_POST['fullname'];
//     $username=$_POST['username'];
//     $email=$_POST['email'];
//     $position=$_POST['position'];



//     $qry="UPDATE tb_admin set email='".$email."',fullname ='".$fullname."', username ='".$username."', position ='".$position."'  WHERE user_id = '".$user_id."'";

//     //  echo $qry; exit;
//     $result = mysqli_query($con,$qry);
//     // echo $result;
//     $row=mysqli_fetch_assoc($result);

//     if($row['user_role']==1){

//         header("location:manage_admin.php");
//     }else{
//         header("location:manage_emp.php");
//     }
// }
?>

<?php
include '../include/config.php';

if (isset($_POST['update'])) {
    $user_id = $_POST['user_id'];
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $position = $_POST['position'];

    $qry = "UPDATE tb_admin SET email = '$email', fullname = '$fullname', username = '$username', position = '$position' WHERE user_id = '$user_id'";
    $result = mysqli_query($con, $qry);

    if ($result) {
        // Select the updated data to determine user role
        $select_qry = "SELECT user_role FROM tb_admin WHERE user_id = '$user_id'";
        $select_result = mysqli_query($con, $select_qry);

        if ($select_result && mysqli_num_rows($select_result) > 0) {
            $row = mysqli_fetch_assoc($select_result);
            if ($row['user_role'] == 1) {
                header("location:manage_admin.php");
            } else {
                header("location:manage_emp.php");
            }
        } else {
            echo "Error fetching updated user role: " . mysqli_error($con);
        }
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>
