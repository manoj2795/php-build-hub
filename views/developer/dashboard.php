<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Developer Dashboard</h2>
        <p class="text-muted">Manage your projects and upload new builds.</p>
    </div>
</div>

<?php SessionHelper::flash('upload_message'); ?>

<div class="row">
    <div class="col-md-8">
        <h4 class="fw-bold mb-3">Assigned Projects</h4>
        <div class="row">
            <?php foreach ($data['projects'] as $project) : ?>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <?php if ($project['platform'] == 'android') : ?>
                                    <div class="bg-success-subtle text-success p-2 rounded-2 me-3">
                                        <i class="fab fa-android fa-lg"></i>
                                    </div>
                                <?php elseif ($project['platform'] == 'ios') : ?>
                                    <div class="bg-dark-subtle text-dark p-2 rounded-2 me-3">
                                        <i class="fab fa-apple fa-lg"></i>
                                    </div>
                                <?php else : ?>
                                    <div class="bg-primary-subtle text-primary p-2 rounded-2 me-3">
                                        <i class="fas fa-mobile-alt fa-lg"></i>
                                    </div>
                                <?php endif; ?>
                                <h5 class="fw-bold mb-0"><?php echo $project['project_name']; ?></h5>
                            </div>
                            <p class="text-muted small mb-4"><?php echo $project['description'] ?: 'No description.'; ?></p>
                            <div class="d-grid">
                                <a href="<?php echo APP_URL; ?>/developer/upload" class="btn btn-primary fw-bold rounded-3">
                                    <i class="fas fa-cloud-upload-alt me-2"></i> Upload New Build
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Quick Upload</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">Select a project to start uploading your latest build.</p>
                <div class="d-grid gap-2">
                    <?php if (empty($data['projects'])) : ?>
                        <div class="alert alert-warning small">No projects assigned to you yet.</div>
                    <?php else : ?>
                        <a href="<?php echo APP_URL; ?>/developer/upload" class="btn btn-outline-primary fw-bold p-3 border-dashed">
                            <i class="fas fa-plus-circle me-2"></i> Start Uploading
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-dashed {
    border-style: dashed !important;
}
</style>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
