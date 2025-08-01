<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-info sidebar sidebar-dark accordion" id="accordionSidebar">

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
        <a class="nav-link" href="admin_dashboard.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
            <i class="fa fa-users" aria-hidden="true"></i>
            <span>Adminisation</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="./manage_admin.php">Manage Admin</a>
                <a class="collapse-item" href="./manage_emp.php">Manage Employee</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Task Management Menu -->
    <li class="nav-item">
        <a class="nav-link" href="./task_management.php">
            <i class="fa fa-tasks" aria-hidden="true"></i>
            <span>Task Management</span></a>
    </li>

    <!-- Nav Item - Attendence Menu -->
    <li class="nav-item">
        <a class="nav-link" href="./attendance.php">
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
                <a class="collapse-item" href="./task_report.php">Task Report</a>
                <a class="collapse-item" href="./attendance_report.php">Attendance Report</a>
                <a class="collapse-item" href="./other_reports.php">Other Reports</a>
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