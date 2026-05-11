<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
        <p class="text-muted">Here's what's happening in BuildHub today.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-0">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary text-white me-3">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Projects</h6>
                    <h3 class="fw-bold mb-0"><?php echo $data['total_projects']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success text-white me-3">
                    <i class="fas fa-code"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Developers</h6>
                    <h3 class="fw-bold mb-0"><?php echo $data['total_developers']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning text-white me-3">
                    <i class="fas fa-flask"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Testers</h6>
                    <h3 class="fw-bold mb-0"><?php echo $data['total_testers']; ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger text-white me-3">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Uploads</h6>
                    <h3 class="fw-bold mb-0"><?php echo $data['total_builds']; ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Uploads -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Recent Uploads</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Project</th>
                                <th>Version</th>
                                <th>Platform</th>
                                <th>Uploaded By</th>
                                <th class="text-end pe-4">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['recent_uploads'])) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No recent uploads found.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($data['recent_uploads'] as $build) : ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold"><?php echo $build['project_name']; ?></td>
                                        <td><span class="badge bg-light text-dark"><?php echo $build['version_name']; ?> (<?php echo $build['version_code']; ?>)</span></td>
                                        <td>
                                            <?php if ($build['build_type'] == 'APK') : ?>
                                                <i class="fab fa-android text-success me-1"></i> Android
                                            <?php else : ?>
                                                <i class="fab fa-apple text-dark me-1"></i> iOS
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $build['developer_name']; ?></td>
                                        <td class="text-end pe-4 small text-muted"><?php echo date('M d, Y', strtotime($build['uploaded_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 text-center py-3">
                <a href="<?php echo APP_URL; ?>/admin/builds" class="text-primary fw-semibold text-decoration-none small">View All Builds <i class="fas fa-chevron-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo APP_URL; ?>/admin/projects/add" class="btn btn-outline-primary text-start p-3 border-dashed">
                        <i class="fas fa-plus-circle me-2"></i> Create New Project
                    </a>
                    <a href="<?php echo APP_URL; ?>/admin/users/add" class="btn btn-outline-success text-start p-3 border-dashed">
                        <i class="fas fa-user-plus me-2"></i> Add New User
                    </a>
                    <a href="<?php echo APP_URL; ?>/admin/builds" class="btn btn-outline-info text-start p-3 border-dashed">
                        <i class="fas fa-search me-2"></i> Search Builds
                    </a>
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
