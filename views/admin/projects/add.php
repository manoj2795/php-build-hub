<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <a href="<?php echo APP_URL; ?>/admin/projects" class="btn btn-light rounded-pill shadow-sm mb-3">
            <i class="fas fa-arrow-left me-2"></i> Back to Projects
        </a>
        <h2 class="fw-bold">Create New Project</h2>
        <p class="text-muted">Define a new application for build distribution.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="<?php echo APP_URL; ?>/admin/add_project" method="POST">
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">Project Name</label>
                        <input type="text" name="name" id="name" class="form-control form-control-lg bg-light <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>" placeholder="e.g. My Awesome App">
                        <span class="invalid-feedback"><?php echo $data['name_err']; ?></span>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control bg-light" placeholder="What is this project about?"><?php echo $data['description']; ?></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="platform" class="form-label fw-semibold">Target Platform</label>
                            <select name="platform" id="platform" class="form-select bg-light">
                                <option value="android" <?php echo ($data['platform'] == 'android') ? 'selected' : ''; ?>>Android Only</option>
                                <option value="ios" <?php echo ($data['platform'] == 'ios') ? 'selected' : ''; ?>>iOS Only</option>
                                <option value="both" <?php echo ($data['platform'] == 'both') ? 'selected' : ''; ?>>Both (Cross-platform)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Project Status</label>
                            <select name="status" id="status" class="form-select bg-light">
                                <option value="active" <?php echo ($data['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($data['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5 rounded-3 fw-bold shadow-sm">
                            <i class="fas fa-plus-circle me-2"></i> Create Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
