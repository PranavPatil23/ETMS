<?php
session_start();
include '../include/config.php';

// Check if the user is logged in
if (!isset($_SESSION['u_id'])) {
    echo "User not logged in.";
    exit;
}

$user_id = $_SESSION['u_id']; // Current user's session ID
$tasks = isset($_SESSION['tasks']) ? $_SESSION['tasks'] : []; // Get filtered tasks from session
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Task Reports</title>
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include '../include/emp_sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include '../include/navbar.php'; ?>

                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Task Reports</h1>
                        <div class="d-sm-flex align-items-center">
                            <form action="task_filter.php" method="POST" class="mr-1">
                                <input type="date" name="begin" class="btn" style="border:2px solid black" value="" min="1997-01-01" max="2030-12-31">
                                <input type="date" name="end" class="btn" style="border:2px solid black" value="" min="1997-01-01" max="2030-12-31">
                                <button name="filter_task" class="btn btn-primary btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fa fa-filter"></i>
                                    </span>
                                    <span class="text">Filter</span>
                                </button>
                            </form>

                            <form action="generate_pdf.php" method="post">
                                <button type="submit" name="report" class="btn btn-success btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fa fa-print"></i>
                                    </span>
                                    <span class="text">Print</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- DataTales Example -->
                    <?php if (count($tasks) > 0) { ?>
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Task List</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Sr. No</th>
                                                <th>Task Title</th>
                                                <th>Assigned to</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($tasks as $index => $task) { ?>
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
                        <p>No tasks found for the selected date range.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Scripts -->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.min.js"></script>
    <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="../js/demo/datatables-demo.js"></script>
</body>
</html>
