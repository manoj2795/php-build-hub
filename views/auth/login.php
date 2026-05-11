<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="fw-bold mb-0"><i class="fas fa-layer-group me-2"></i>BuildHub</h3>
                    <p class="mb-0 opacity-75">APK & IPA Distribution Portal</p>
                </div>
                <div class="card-body p-5">
                    <h4 class="text-center mb-4">Login to your account</h4>
                    
                    <form action="<?php echo APP_URL; ?>/auth/login" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" id="email" class="form-control bg-light border-start-0 <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" placeholder="Enter email">
                                <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control bg-light border-start-0 <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" placeholder="Enter password">
                                <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold py-3 shadow-sm transition-all hover-up">
                                Sign In <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-3">
                    <span class="text-muted small">Need access? Contact your system administrator.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.transition-all {
    transition: all 0.3s ease;
}
.hover-up:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
}
</style>

<?php require APPROOT . '/views/inc/footer.php'; ?>
