<?php
session_start();
include '../include/config.php';
error_reporting(0);
?>

<?php

if (!isset($_SESSION['attens'])) {
    // echo "No tasks found";
    // exit;
}
$user_id = $_SESSION['u_id'];
$attens = isset($_SESSION['attens']) ? $_SESSION['attens'] : [];
// $attens = $_SESSION['attens'];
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
        <?php include '../include/emp_sidebar.php'; ?>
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
                        <h1 class="h3 mb-0 text-gray-800">Attendance Reports</h1>

                        <div class="d-sm-flex align-items-center">
                            <form action="attenemp_filter.php" method="POST" class="mr-1">
                                <input type="date" name="begin" class="btn" style="border:2px solid black" placeholder="dd-mm-yyyy" value="" min="1997-01-01" max="2030-12-31">
                                <input type="date" name="end" class="btn" style="border:2px solid black" placeholder="dd-mm-yyyy" value="" min="1997-01-01" max="2030-12-31">
                                <!-- <input type="submit" value="filter" name="filter_task"> -->
                                <button name="filter_atten" class="btn btn-primary btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fa fa-filter" aria-hidden="true"></i>
                                    </span>
                                    <span class="text">Filter</span>
                                </button>
                            </form>

                            <form action="generateemp_atten.php" method="post">
                                <!-- <input type="submit" name="report" > -->
                                <button type="submit" name="report" class="btn btn-success btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fa fa-print" aria-hidden="true"></i>
                                    </span>
                                    <span class="text">Print</span>
                                </button>
                            </form>
                        </div>

                    </div>


                    <!-- <h1 class="h3 mb-2 text-gray-800">Tables</h1> -->


                       <!-- DataTales Example -->
                    <?php if (isset($_SESSION['attens']) && $_SESSION['attens'] !== null) { ?>
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary"></h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Sr.no</th>
                                                <th>Name</th>
                                                <th>In Time</th>
                                                <th>Out Time</th>
                                                <th>Total Duration</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>Sr.no</th>
                                                <th>Name</th>
                                                <th>In Time</th>
                                                <th>Out Time</th>
                                                <th>Total Duration</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php
                                            // $qry = "SELECT * FROM attendance_info";
                                            // $result = mysqli_query($con, $qry);

                                            // while ($row = mysqli_fetch_assoc($result)) {
                                            ?>
                                            <?php foreach ($_SESSION['attens'] as $atten) { ?>
                                                <tr>
                                                    <td><?php echo $atten['aten_id']; ?></td>
                                                    <td><?php echo $atten['username']; ?></td>
                                                    <td><?php echo $atten['in_time']; ?></td>
                                                    <td><?php echo $atten['out_time']; ?></td>
                                                    <td><?php echo $atten['total_duration']; ?></td>

                                                <?php } ?>
                                                </tr>
                                        </tbody>
                                    </table>
                                <?php } else { ?>
                                    <p>No tasks found for the specified time range.</p>
                                <?php } ?>
                                </div>
                            </div>
                        </div>
                        <!-- </form> -->
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <!-- <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer> -->
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->




    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>


    <!-- ADD emp Modal-->
    <div class="modal fade" id="AddEmpModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Employee</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="user" action="emp_data.php" method="POST">
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="text" name="fullname" class="form-control form-control-user" id="exampleFirstName" placeholder="Full Name">
                            </div>
                            <div class="col-sm-6">
                                <input type="text" name="username" class="form-control form-control-user" id="exampleLastName" placeholder="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" name="email" class="form-control form-control-user" id="exampleInputEmail" placeholder="Email Address">
                        </div>
                        <div class="form-group">
                            <input type="text" name="position" class="form-control form-control-user" id="exampleInputEmail" placeholder="Position">
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="password" name="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Password">
                            </div>

                        </div>
                        <button name="addemp" class="btn btn-primary btn-user btn-block">
                            Add Employee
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