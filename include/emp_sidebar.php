<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">ETMS</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="./emp_dashboard.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    
    <!-- Nav Item - Profile Menu -->
    <li class="nav-item">
        <a class="nav-link" href="./profile.php">
            <i class="fa fa-check-square" aria-hidden="true"></i>
            <span>Profile</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="./changepass.php">
            <i class="fa fa-check-square" aria-hidden="true"></i>
            <span>Change Password</span></a>
    </li>

    <!-- Nav Item - Task Management Menu -->
    <li class="nav-item">
        <a class="nav-link" href="./task_manage.php">
            <i class="fa fa-tasks" aria-hidden="true"></i>
            <span>Task Management</span></a>
    </li>

    <!-- Nav Item - Attendence Menu -->
    <li class="nav-item">
        <a class="nav-link" href="./emp_attendance.php">
            <i class="fa fa-check-square" aria-hidden="true"></i>
            <span>Attendence</span></a>
    </li>

        <!-- Nav Item - Pages Collapse Reports Menu -->
        <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReport" aria-expanded="true" aria-controls="collapseTwo">
        <i class="fa fa-file" aria-hidden="true"></i>
            <span>Reports</span>
        </a>
        <div id="collapseReport" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="./taskemp_report.php">Task Report</a>
                <a class="collapse-item" href="./attendanceemp_report.php">Attendance Report</a>
                <a class="collapse-item" href="./otheremp_reports.php">Other Reports</a>
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->