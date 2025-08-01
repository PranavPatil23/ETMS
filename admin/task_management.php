<?php session_start();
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

    <title>SB Admin 2 - Tables</title>

    <!-- Custom fonts for this template -->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom styles for this template -->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include '../include/sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include '../include/navbar.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Task Management</h1>
                        <button data-toggle="modal" data-target="#taskModal" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-flag"></i>
                                <!-- <i class="fa-thin fa-square-pen"></i> -->
                            </span>
                            <span class="text">Assign New Task</span>
                        </button>
                    </div>


                    <!-- <h1 class="h3 mb-2 text-gray-800">Tables</h1> -->


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"></h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr.No</th>
                                            <th>Task Title</th>
                                            <th>Assigned to</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Status</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                            <th>View</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Sr.No</th>
                                            <th>Task Title</th>
                                            <th>Assigned to</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Status</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                            <th>View</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        // $qry = "SELECT * FROM task_info";
                                        $qry = "select tb_admin.username, tb_admin.user_id, task_info.t_title, task_info.t_user_id, task_info.status,task_info.t_description,task_info.t_start_time,task_info.t_end_time,task_info.task_id from tb_admin INNER JOIN task_info ON tb_admin.user_id=task_info.t_user_id";
                                        $result = mysqli_query($con,$qry);

                                        while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $row['task_id']; ?></td>
                                                <td><?php echo $row['t_title']; ?></td>
                                                <td><?php echo $row['username']; ?></td>
                                                <td><?php echo $row['t_start_time']; ?></td>
                                                <td><?php echo $row['t_end_time']; ?></td>
                                                <td><?php echo $row['status']; ?></td>
                                                <td>
                                                    <form action="admin_task_edit.php" method="POST">
                                                         <input type="hidden" name="task_id" value="<?php echo $row['task_id'];?>">
                                                       
                                                        <button href="#" type="submit" name="admin_task_edit" class="btn btn-success btn-icon-split">
                                                            <span class="icon text-white-50">
                                                                <i class="fas fa-check"></i>
                                                            </span>
                                                            <span class="text">Edit</span>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td>
                                                    <form action="delete_task.php" method="POST">
                                                        <input type="hidden" name="task_id" value="<?php echo $row['task_id']; ?>">
                                                        
                                                        <button type="submit" name="delete" class="btn btn-danger btn-icon-split">
                                                            <span class="icon text-white-50">
                                                                <i class="fas fa-trash"></i>
                                                            </span>
                                                            <span class="text">Delete</span>
                                                        </button>

                                                    </form>
                                                </td>
                                                <td>
                                                    <form action="view_task.php" method="POST">
                                                        <input type="hidden" name="task_id" value="<?php echo $row['task_id']; ?>">
                                                   
                                                        <button type="submit" name="view" class="btn btn-info btn-icon-split">
                                                            <span class="icon text-white-50">
                                                            <i class="fas fa-info-circle"></i>
                                                            </span>
                                                            <span class="text">view</span>
                                                        </button>

                                                    </form>
                                                </td>
                                            <?php } ?>
                                            </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->




    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>


    <!-- Assign Task to  emp Modal-->
    <div class="modal fade" id="taskModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Assign New Task</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="user" action="task_data.php" method="POST">
                        <div class="form-group">
                            <input type="text" name="t_title" class="form-control form-control-user" id="exampleInputEmail" placeholder="Task Title">
                        </div>
                        <div class="form-group">
                            <input type="text" name="t_description" class="form-control form-control-user" id="exampleInputEmail" placeholder="Description">
                        </div>
                        <div class="form-group">
                            <input type="date" name="t_start_time" class="form-control form-control-user" id="exampleInputEmail" placeholder="Start date">
                        </div>
                        <div class="form-group">
                            <input type="date" name="t_end_time" class="form-control form-control-user" id="exampleInputEmail" placeholder="End Date">
                        </div>
                        <div class="form-group row">
                            <select name="t_user_id" style=" width: 100%; margin: 0 20px; height: 40px; padding: 8px 12px; font-size: 16px; color: #666; background-color: #fff; border: 1px solid #ddd; border-radius: 50px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); transition: border-color 0.3s ease;">
                                <?php
                                $qry = "SELECT * FROM tb_admin where user_role=2";
                                $result = mysqli_query($con, $qry);
                                while ($row = mysqli_fetch_array($result)) {
                                ?>
                                    <option value="<?php echo htmlspecialchars($row['user_id']); ?>">
                                        <?php echo htmlspecialchars($row['fullname']); ?>
                                    </option>
                                <?php } ?>
                            </select>

                        </div>
                        <button name="task" class="btn btn-primary btn-user btn-block">
                            Assign Task
                        </button>
                    </form>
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

    <!-- Page level plugins -->
    <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../js/demo/datatables-demo.js"></script>

</body>

</html>