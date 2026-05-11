<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <a href="<?php echo APP_URL; ?>/admin/users" class="btn btn-light rounded-pill shadow-sm mb-3">
            <i class="fas fa-arrow-left me-2"></i> Back to Users
        </a>
        <h2 class="fw-bold">Add New User</h2>
        <p class="text-muted">Create a new system user with specific roles and permissions.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="<?php echo APP_URL; ?>/admin/add_user" method="POST">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control bg-light <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>" placeholder="e.g. John Doe">
                            <span class="invalid-feedback"><?php echo $data['name_err']; ?></span>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control bg-light <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" placeholder="e.g. john@example.com">
                            <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="password" class="form-control bg-light <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" placeholder="Minimum 6 characters">
                            <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
                        </div>
                        <div class="col-md-6">
                            <label for="role_id" class="form-label fw-semibold">User Role</label>
                            <select name="role_id" id="role_id" class="form-select bg-light">
                                <?php foreach ($data['roles'] as $role) : ?>
                                    <option value="<?php echo $role['id']; ?>" <?php echo ($data['role_id'] == $role['id']) ? 'selected' : ''; ?>>
                                        <?php echo ucfirst($role['role_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="platform" class="form-label fw-semibold">Platform Specialization</label>
                            <select name="platform" id="platform" class="form-select bg-light">
                                <option value="android" <?php echo ($data['platform'] == 'android') ? 'selected' : ''; ?>>Android Only</option>
                                <option value="ios" <?php echo ($data['platform'] == 'ios') ? 'selected' : ''; ?>>iOS Only</option>
                                <option value="both" <?php echo ($data['platform'] == 'both') ? 'selected' : ''; ?>>Both (Cross-platform)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Account Status</label>
                            <select name="status" id="status" class="form-select bg-light">
                                <option value="active" <?php echo ($data['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($data['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5 rounded-3 fw-bold">
                            <i class="fas fa-save me-2"></i> Save User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
