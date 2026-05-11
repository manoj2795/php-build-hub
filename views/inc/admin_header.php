<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Admin Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/admin.css">
</head>
<body class="bg-light">

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-white border-end shadow-sm" id="sidebar-wrapper">
        <div class="sidebar-heading border-bottom py-4 px-4 bg-primary text-white">
            <h5 class="fw-bold mb-0"><i class="fas fa-layer-group me-2"></i>BuildHub</h5>
        </div>
        <div class="list-group list-group-flush mt-3 px-3">
            <?php if ($_SESSION['user_role'] === 'admin') : ?>
                <a href="<?php echo APP_URL; ?>/admin/dashboard" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'dashboard' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-tachometer-alt me-3"></i>Dashboard
                </a>
                <div class="text-uppercase text-muted small fw-bold mt-4 mb-2 ps-3">Management</div>
                <a href="<?php echo APP_URL; ?>/admin/projects" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'projects' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-project-diagram me-3"></i>Projects
                </a>
                <a href="<?php echo APP_URL; ?>/admin/users" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'users' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-users me-3"></i>User Management
                </a>
                <a href="<?php echo APP_URL; ?>/admin/builds" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'builds' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-box-open me-3"></i>Build Management
                </a>
                <a href="<?php echo APP_URL; ?>/admin/activity" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'activity' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-history me-3"></i>Activity Logs
                </a>
            <?php elseif ($_SESSION['user_role'] === 'developer') : ?>
                <a href="<?php echo APP_URL; ?>/developer/dashboard" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'dashboard' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-tachometer-alt me-3"></i>Dashboard
                </a>
                <a href="<?php echo APP_URL; ?>/developer/upload" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'upload' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-cloud-upload-alt me-3"></i>Upload Build
                </a>
            <?php elseif ($_SESSION['user_role'] === 'tester') : ?>
                <a href="<?php echo APP_URL; ?>/tester/dashboard" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'dashboard' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-tachometer-alt me-3"></i>Dashboard
                </a>
                <a href="<?php echo APP_URL; ?>/tester/builds" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 <?php echo ($data['active'] ?? '') == 'builds' ? 'active bg-primary' : ''; ?>">
                    <i class="fas fa-box-open me-3"></i>Available Builds
                </a>
            <?php endif; ?>
            
            <div class="text-uppercase text-muted small fw-bold mt-4 mb-2 ps-3">Account</div>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="list-group-item list-group-item-action border-0 rounded-3 mb-1 py-3 text-danger">
                <i class="fas fa-sign-out-alt me-3"></i>Logout
            </a>
        </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 px-4 shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-light" id="menu-toggle"><i class="fas fa-bars"></i></button>
                
                <div class="ms-auto d-flex align-items-center">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                <?php echo substr($_SESSION['user_name'], 0, 1); ?>
                            </div>
                            <span class="fw-semibold"><?php echo $_SESSION['user_name']; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user-circle me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="<?php echo APP_URL; ?>/auth/logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
