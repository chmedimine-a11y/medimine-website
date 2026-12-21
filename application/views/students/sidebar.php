<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SHIP Student Portal</title>

<!-- Bootstrap 4 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
:root {
    --ship-blue: #3399ff; /* Sidebar primary color */
    --ship-dark: #2c3e50;
    --bg-light: #f4f7f6;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background-color: var(--bg-light);
    overflow-x: hidden;
}

.wrapper { display: flex; width: 100%; align-items: stretch; }

/* ===== SIDEBAR ===== */
#sidebar {
    min-width: 250px;
    max-width: 250px;
    background: #027fde;
    color: #fff;
    transition: all 0.3s ease;
    min-height: 100vh;
    z-index: 999;
}

#sidebar.active { margin-left: -250px; }

#sidebar .sidebar-header { padding: 11px; border-bottom: 1px solid rgba(255,255,255,0.2); }
#sidebar .sidebar-header h4 { margin:0; font-weight:600; }
#sidebar .sidebar-header small { color: rgba(255,255,255,0.8); }

#sidebar ul.components { padding: 20px 0; list-style: none; }
#sidebar ul li a {
    padding: 12px 20px;
    font-size: .9em;
    display: block;
    color: rgba(255,255,255,0.9);
    text-decoration: none;
    transition: 0.3s;
    border-radius: 4px;
}
#sidebar ul li a:hover { background: rgba(255,255,255,0.2); color:#fff; }
#sidebar ul li.active > a { background: rgba(255,255,255,0.3); border-left: 4px solid #fff; }

/* ===== CONTENT ===== */
#content { width: 100%; transition: all 0.3s; }

.navbar-custom {
    background: var(--ship-blue);
    color: white;
    padding: 12px 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.btn-logout-custom {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 4px;
}
.btn-logout-custom:hover { background: #fff; color: var(--ship-blue); }

/* ===== MOBILE ===== */
@media (max-width: 768px) {
    #sidebar { margin-left: -250px; position: fixed; top:0; left:0; }
    #sidebar.active { margin-left: 0; }
    #content { width: 100%; }
}
</style>
</head>

<body>
<div class="wrapper">

    <!-- SIDEBAR -->
    <nav id="sidebar">
        <div class="sidebar-header">
            
            <h6 style="margin-left: 10px;">Student Portal</h6>
        </div>

       <ul class="components">
<!--
    <li class="<?= ($this->uri->segment(2) == 'dashboard') ? 'active' : '' ?>">
        <a href="<?= site_url('students_profile/dashboard') ?>">
            <i class="fas fa-home mr-2"></i> Dashboard
        </a>
    </li>-->
     <li class="<?= ($this->uri->segment(2) == 'view_profile') ? 'active' : '' ?>">
        <a href="<?= site_url('students_profile/view_profile') ?>">
            <i class="fas fa-user-circle mr-2"></i> My Profile
        </a>
    </li>
    

    <li class="<?= ($this->uri->segment(2) == 'my_report') ? 'active' : '' ?>">
        <a href="<?= site_url('students_profile/my_report') ?>">
            <i class="fas fa-file-medical mr-2"></i> My Records
        </a>
    </li>

    <li class="<?= ($this->uri->segment(2) == 'health_record') ? 'active' : '' ?>">
        <a href="<?= site_url('students_profile/health_record') ?>">
            <i class="fas fa-notes-medical mr-2"></i> My history
        </a>
    </li>
<!--
    <li class="<?= ($this->uri->segment(2) == 'submit_documents') ? 'active' : '' ?>">
        <a href="<?= site_url('students_profile/submit_documents') ?>">
            <i class="fas fa-file-upload mr-2"></i> Submit Documents
        </a>
    </li>-->

    <li class="<?= ($this->uri->segment(2) == 'make_appointment') ? 'active' : '' ?>">
        <a href="<?= site_url('students_profile/make_appointment') ?>">
            <i class="fas fa-calendar-check mr-2"></i> Make Appointment
        </a>
    </li>
<!--
    <li class="<?= ($this->uri->segment(2) == 'doctor_list') ? 'active' : '' ?>">
        <a href="<?= site_url('students_profile/doctor_list') ?>">
            <i class="fas fa-user-md mr-2"></i> Doctor List
        </a>
    </li>-->

   

    <li>
        <a href="<?= site_url('ship_auth/logout') ?>" class="text-warning">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
    </li>
</ul>

    </nav>

    <!-- CONTENT -->
    <div id="content">

        <!-- HEADER NAV -->
      <nav class="navbar-custom d-flex justify-content-between align-items-center position-relative">
    <!-- Left: Sidebar button -->
    <button type="button" id="sidebarCollapse" class="btn text-white p-0">
        <i class="fas fa-bars fa-lg"></i>
    </button>

    <!-- Center: Title -->
    <div class="position-absolute w-100 text-center" style="left: 0; pointer-events: none;">
        <!-- Full text for md+ screens -->
        <span class="d-none d-md-inline" style="font-size: 15px; font-weight: 400; color: #fff; pointer-events: auto;">
            Medimine Diagnostic & Consultation Center
        </span>
        <!-- Short text for small screens -->
        <span class="d-inline d-md-none" style="font-size: 15px; font-weight: 400; color: #fff; pointer-events: auto;">
            Medimine Consultation Center
        </span>
    </div>

    <!-- Right: User info + Logout -->
    <div class="d-flex align-items-center">
        <span class="mr-3 font-weight-bold d-none d-md-inline">
            <i class="fas fa-user-graduate mr-1"></i> <?= $this->session->userdata('name'); ?>
        </span>
       <!-- <a href="<?= site_url('ship_auth/logout') ?>" class="btn btn-sm btn-logout-custom px-3">Logout</a>-->
    </div>
</nav>




<!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
    });

    // Auto-hide sidebar on mobile when a link is clicked
    if ($(window).width() <= 768) {
        $('#sidebar ul li a').on('click', function(){
            $('#sidebar').removeClass('active');
        });
    }
});
</script>
</body>
</html>
