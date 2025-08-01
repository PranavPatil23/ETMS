<?php session_start();
include '../include/config.php';
date_default_timezone_set('Asia/Calcutta');
error_reporting(0);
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
    <style>
        /* Default state */

        .my-clock-btn .icon {
            margin-right: 5px;
        }

        /* Toggled state */
        .my-clock-btn-toggled {
            background-color: red !important;
            border-color: red !important;
        }

        .my-clock-btn-toggled .text {
            color: white;
        }
        
    </style>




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
                        <h1 class="h3 mb-0 text-gray-800">Attendance</h1>
                        <!-- <button id="myClockButton" class="btn btn-primary btn-icon-split my-clock-btn">
                            <span class="icon text-white-50">
                                <i class="fa fa-toggle-off" aria-hidden="true"></i>
                            </span>
                            <span class="text">Clock In</span>
                        </button> -->
                        
                        <?php if (!$_SESSION['in'])
                            {
                                $id = $_SESSION["u_id"]; 
                                echo '
                        <form action="att.php" method="post">
                            <input type="hidden" name="id" value="'.$id.'"> 
                                    <button id="show_button" name="clk_in" type="submit" class="btn btn-primary btn-icon-split my-clock-btn">
                                <span class="icon text-white-50">
                                    <i class="fa fa-toggle-on" aria-hidden="true"></i>
                                </span>
                                <span class="text">Clock In</span>
                            </button>
                                </form>
                        
                                ';
                            }
                            if($_SESSION['in'])
                            {
                            echo '

                        <form action="clkout.php" method="post">
                            ';
                             $qry = "select * from attendance_info; ";
                            //$qry = "SELECT * FROM attendance_info WHERE atn_user_id = " . $_SESSION['u_id'] . " ";
                            $result = mysqli_query($con, $qry);
                           while( $row = mysqli_fetch_assoc($result)){
                             $id=$row['aten_id'];
                           }
                            echo '
                                <input type="hidden" name="id" value="'.$id. '">

                            <button style="background-color: red;" id="myClockButton" name="clk_out" type="submit" class="btn btn-primary btn-icon-split my-clock-btn">
                                <span class="icon text-white-50">
                                    <i class="fa fa-toggle-off" aria-hidden="true"></i>
                                </span>
                                <span class="text">Clock out</span>
                            </button>
                           
                        </form> ';
                             } ?>
                        
                    </div>

                    <!-- DataTables Example -->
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
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Sr.no</th>
                                            <th>Name</th>
                                            <th>In Time</th>
                                            <th>Out Time</th>
                                            <th>Total Duration</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        $qry = "SELECT * FROM tb_admin INNER JOIN attendance_info ON tb_admin.user_id=attendance_info.atn_user_id  WHERE DATE(in_time) = CURDATE() or status = 'pending'";
                                        // $qry = "SELECT * FROM attendance_info WHERE DATE(in_time) = CURDATE() or status = 'pending'";
                                        $result = mysqli_query($con, $qry);


                                        while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $row['aten_id'];  ?></td>
                                                <td><?php echo $row['username'];  ?></td>
                                                <!-- <td><?php //echo $row['atn_user_id']; ?></td> -->
                                                <td><?php echo $row['in_time']; ?></td>
                                                <td><?php echo $row['out_time']; ?></td>
                                                <td><?php echo $row['total_duration']; ?></td>
                                                <td><?php echo $row['status']; ?></td>
                                                <td>
                                                    <form action="att_delete.php" method="POST">
                                                        <input type="hidden" name="aten_id" value="<?php echo $row['aten_id']; ?>">
                                                        <button type="submit" name="delete" class="btn btn-danger btn-icon-split">
                                                            <span class="icon text-white-50">
                                                                <i class="fas fa-trash"></i>
                                                            </span>
                                                            <span class="text">Delete</span>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php } ?>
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

    <script>
        // var button = document.getElementById('show_button')
        // button.addEventListener('click', hideshow, false);

        // function showhide() {
        //     document.getElementById('show_button').style.display = 'none';
            
        //     document.getElementById('myClockButton').style.display = 'block'
        // }


        // function formatTime(date) {
        //     // Calculate IST time (UTC+5:30)
        //     var istOffset = 5.5 * 60 * 60 * 1000;
        //     var istTime = new Date(date.getTime() + istOffset);
        //     return istTime.toISOString().slice(0, 19).replace('T', ' ');
        // }

        // function ClockIn() {
        //     const d = new Date();
        //     var inTime = "Hello" //formatTime(d);
        //     document.getElementById('inTime').innerHTML = inTime;


        // }

        // function ClockOut() {
        //     const d = new Date();
        //     document.getElementById('outTime').innerHTML = formatTime(d);
        //     calculateTimeDifference();
        // }

        // function toggleClock() {
        //     var button = document.getElementById("myClockButton");
        //     var icon = button.querySelector(".icon i");
        //     var text = button.querySelector(".text");

        //     if (button.classList.contains("my-clock-btn-toggled")) {
        //         // Toggle off (Clock Out)
        //         ClockOut();
        //         button.classList.remove("my-clock-btn-toggled");
        //         icon.classList.remove("fa-toggle-on");
        //         icon.classList.add("fa-toggle-off");
        //         text.textContent = "Clock In";
        //     } else {
        //         // Toggle on (Clock In)
        //         ClockIn();
        //         button.classList.add("my-clock-btn-toggled");
        //         icon.classList.remove("fa-toggle-off");
        //         icon.classList.add("fa-toggle-on");
        //         text.textContent = "Clock Out";
        //     }
        // }

        // function calculateTimeDifference() {
        //     var inTimeElement = document.getElementById('inTime');
        //     var outTimeElement = document.getElementById('outTime');

        //     if (inTimeElement && outTimeElement) {
        //         var inTime = new Date(inTimeElement.innerText.replace(' ', 'T') + 'Z');
        //         var outTime = new Date(outTimeElement.innerText.replace(' ', 'T') + 'Z');

        //         if (!isNaN(inTime.getTime()) && !isNaN(outTime.getTime())) {
        //             var timeDifference = new Date(outTime - inTime);

        //             var hours = timeDifference.getUTCHours();
        //             var minutes = timeDifference.getUTCMinutes();
        //             var seconds = timeDifference.getUTCSeconds();

        //             document.getElementById('timeDifference').innerText = "Total Duration: " + hours + "h " + minutes + "m " + seconds + "s";
        //         }
        //     }
        // }
    </script>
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