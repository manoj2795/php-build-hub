<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Tester Dashboard</h2>
        <p class="text-muted">Access and test the latest builds assigned to you.</p>
    </div>
</div>

<div class="row">
    <!-- Assigned Projects -->
    <div class="col-md-12 mb-4">
        <h4 class="fw-bold mb-3">Assigned Projects</h4>
        <div class="row">
            <?php foreach ($data['projects'] as $project) : ?>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <?php if ($project['platform'] == 'android') : ?>
                                    <div class="bg-success-subtle text-success p-2 rounded-2 me-3">
                                        <i class="fab fa-android"></i>
                                    </div>
                                <?php elseif ($project['platform'] == 'ios') : ?>
                                    <div class="bg-dark-subtle text-dark p-2 rounded-2 me-3">
                                        <i class="fab fa-apple"></i>
                                    </div>
                                <?php else : ?>
                                    <div class="bg-primary-subtle text-primary p-2 rounded-2 me-3">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                <?php endif; ?>
                                <h5 class="fw-bold mb-0"><?php echo $project['project_name']; ?></h5>
                            </div>
                            <p class="text-muted small mb-4"><?php echo $project['description'] ?: 'No description.'; ?></p>
                            <div class="d-grid">
                                <a href="<?php echo APP_URL; ?>/tester/builds/<?php echo $project['id']; ?>" class="btn btn-outline-primary fw-bold rounded-3">
                                    View Builds <i class="fas fa-chevron-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
