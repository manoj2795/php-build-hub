<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-6 text-center">
            <div class="card shadow-sm border-0 rounded-4 p-5">
                <i class="fas fa-exclamation-triangle text-danger fa-5x mb-4"></i>
                <h2 class="fw-bold text-dark">403 - Unauthorized Access</h2>
                <p class="text-muted mb-4">You do not have permission to access this page. If you believe this is an error, please contact your administrator.</p>
                <div class="d-grid gap-2 col-6 mx-auto">
                    <a href="<?php echo APP_URL; ?>" class="btn btn-primary btn-lg rounded-3 fw-bold">
                        <i class="fas fa-home me-2"></i>Go Back Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
