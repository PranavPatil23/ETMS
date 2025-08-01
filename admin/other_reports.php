<?php
session_start();
include '../include/config.php';
error_reporting(0);


// Check if tasks are set in the session
// if (!isset($_SESSION['tasks'])) {
//     echo "No tasks found";
//     exit;
// }

$tasks = $_SESSION['tasks'];

// Get the report type from the session
$report_type = isset($_SESSION['report_type']) ? $_SESSION['report_type'] : 'all';

// Set the heading text based on the report type
$heading = '';

switch ($report_type) {
    case 'complete':
        $heading = 'Completed Tasks';
        break;
    case 'incomplete':
        $heading = 'Incomplete Tasks';
        break;
    case 'Inprogress':
        $heading = 'In Progress Tasks';
        break;
    default:
        $heading = 'All Tasks';
        break;
}
$_SESSION['heading'] = $heading;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Task Reports</title>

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
                        <h1 class="h3 mb-0 text-gray-800"><?php echo $heading; ?></h1>

                        <div class="d-sm-flex align-items-center">
                            <form action="filter_other.php" method="POST" class="mr-1">
                                <select name="report_type" class="btn" style="border:2px solid black">
                                    <option value="all">All Tasks</option>
                                    <option value="complete">Completed Tasks</option>
                                    <option value="incomplete">Incomplete Tasks</option>
                                    <option value="Inprogress">In Progress Tasks</option>
                                </select>

                                <button name="filter_task" class="btn btn-primary btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fa fa-filter" aria-hidden="true"></i>
                                    </span>
                                    <span class="text">Show Report</span>
                                </button>
                            </form>

                            <form action="generate_other.php" method="post">
                                <button type="submit" name="report" class="btn btn-success btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fa fa-print" aria-hidden="true"></i>
                                    </span>
                                    <span class="text">Print</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- DataTales Example -->
                    <?php if (!empty($tasks)) { ?>
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Task Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>sr.no</th>
                                                <th>Task Title</th>
                                                <th>Assigned to</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>sr.no</th>
                                                <th>Task Title</th>
                                                <th>Assigned to</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Status</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php foreach ($tasks as $task) { ?>
                                                <tr>
                                                    <td><?php echo $task['task_id']; ?></td>
                                                    <td><?php echo $task['t_title']; ?></td>
                                                    <td><?php echo $task['username']; ?></td>
                                                    <td><?php echo $task['t_start_time']; ?></td>
                                                    <td><?php echo $task['t_end_time']; ?></td>
                                                    <td><?php echo $task['status']; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <p>No tasks found for the selected report type.</p>
                    <?php } ?>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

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
