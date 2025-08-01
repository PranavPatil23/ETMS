<?php
include '../include/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Register</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">



    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0 ">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Edit Task</h1>
                            </div>
                            <form class="user" action="admin_task_data.php" method="POST">
                                <?php
                                if (isset($_POST['admin_task_edit'])) {
                                    $task_id = $_POST['task_id'];
                                    // $qry = "SELECT * FROM task_info where task_id='" . $task_id . "'";
                                    $qry = "select tb_admin.username, tb_admin.user_id, task_info.t_title, task_info.t_user_id, task_info.status,task_info.t_description,task_info.t_start_time,task_info.t_end_time,task_info.task_id from tb_admin INNER JOIN task_info ON tb_admin.user_id=task_info.t_user_id where task_id='" . $task_id . "'  ";
                                    $result = mysqli_query($con, $qry);
                                    $row = mysqli_fetch_assoc($result);
                                ?>
                                    <input type="hidden" name="task_id" value="<?php echo $task_id; ?>">

                                    <div class="form-group">
                                        <input type="text" name="t_title" value="<?php echo $row['t_title'] ?>" class="form-control form-control-user" id="exampleInputEmail" placeholder="Task Title">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="t_description" value="<?php echo $row['t_description'] ?>" class="form-control form-control-user" id="exampleInputEmail" placeholder="Description">
                                    </div>
                                    <div class="form-group">
                                        <input type="date" name="t_start_time" value="<?php echo $row['t_start_time'] ?>" class="form-control form-control-user" id="exampleInputEmail" placeholder="Start date">
                                    </div>
                                    <div class="form-group">
                                        <input type="date" name="t_end_time" value="<?php echo $row['t_end_time'] ?>" class="form-control form-control-user" id="exampleInputEmail" placeholder="End Date">
                                    </div>
                                    <!-- <div class="form-group">
                                        <input type="text" name="" value="<?php echo $row['username'] ?>" class="form-control form-control-user" id="exampleInputEmail" placeholder="">
                                    </div> -->

                                    <div class="form-group row">
                                        <select name="t_user_id" style=" width: 100%; margin: 0 20px; height: 40px; padding: 8px 12px; font-size: 16px; color: #666; background-color: #fff; border: 1px solid #ddd; border-radius: 50px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); transition: border-color 0.3s ease;">
                                            <?php
                                            $qry = "SELECT * FROM tb_admin where user_role=2";
                                            $result = mysqli_query($con, $qry);
                                            while ($row = mysqli_fetch_array($result)) {
                                            ?>
                                                <option value="<?php echo htmlspecialchars($row['user_id']); ?>">
                                                    <?php echo htmlspecialchars($row['username']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                    <!-- <div class="form-group row">
                                        <select name="t_user_id" style=" width: 100%; margin: 0 20px; height: 40px; padding: 8px 12px; font-size: 16px; color: #666; background-color: #fff; border: 1px solid #ddd; border-radius: 50px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); transition: border-color 0.3s ease;">
                                            <option value="<?php echo htmlspecialchars($row['user_id']); ?>">
                                                <?php echo $row['username'] //echo htmlspecialchars($row['fullname']); 
                                                ?>
                                            </option>
                                        </select>
                                    </div> -->

                                    <div class="form-group row">
                                        <select name="status" style=" width: 100%; margin: 0 20px; height: 40px; padding: 8px 12px; font-size: 16px; color: #666; background-color: #fff; border: 1px solid #ddd; border-radius: 50px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); transition: border-color 0.3s ease;">
                                            <option value="Incomplete">Incomplete</option>
                                            <option value="Inprogress">Inprogress</option>
                                            <option value="complete">complete</option>
                                        </select>
                                    </div>
                                    <button name="update" type="submit" class="btn btn-primary btn-user btn-block">
                                        Update
                                    </button>
                                <?php } ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

</body>

</html>