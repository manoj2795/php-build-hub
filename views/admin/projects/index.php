<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Project Management</h2>
        <p class="text-muted">Create and manage your application builds and flavours.</p>
    </div>
    <a href="<?php echo APP_URL; ?>/admin/projects/add" class="btn btn-primary btn-lg rounded-3 shadow-sm px-4">
        <i class="fas fa-plus-circle me-2"></i> Create New Project
    </a>
</div>

<?php SessionHelper::flash('project_message'); ?>

<div class="row">
    <?php foreach ($data['projects'] as $project) : ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-start">
                    <div class="platform-icon">
                        <?php if ($project['platform'] == 'android') : ?>
                            <div class="bg-success-subtle text-success p-3 rounded-3 mb-3">
                                <i class="fab fa-android fa-2x"></i>
                            </div>
                        <?php elseif ($project['platform'] == 'ios') : ?>
                            <div class="bg-dark-subtle text-dark p-3 rounded-3 mb-3">
                                <i class="fab fa-apple fa-2x"></i>
                            </div>
                        <?php else : ?>
                            <div class="bg-primary-subtle text-primary p-3 rounded-3 mb-3">
                                <i class="fas fa-mobile-alt fa-2x"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                            <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/admin/projects/edit/<?php echo $project['id']; ?>"><i class="fas fa-edit me-2"></i>Edit Project</a></li>
                            <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/admin/projects/flavours/<?php echo $project['id']; ?>"><i class="fas fa-list me-2"></i>Manage Flavours</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><button class="dropdown-item text-danger delete-project" data-id="<?php echo $project['id']; ?>"><i class="fas fa-trash me-2"></i>Delete Project</button></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body px-4 pt-0">
                    <h5 class="fw-bold"><?php echo $project['project_name']; ?></h5>
                    <p class="text-muted small mb-4 text-truncate-2"><?php echo $project['description'] ?: 'No description provided.'; ?></p>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-auto">
                            <span class="badge <?php echo $project['status'] == 'active' ? 'bg-success' : 'bg-danger'; ?> rounded-pill px-3">
                                <?php echo ucfirst($project['status']); ?>
                            </span>
                        </div>
                        <div class="text-muted small">
                            <i class="far fa-calendar-alt me-1"></i> <?php echo date('M Y', strtotime($project['created_at'])); ?>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 p-3 d-flex justify-content-between">
                    <a href="<?php echo APP_URL; ?>/admin/projects/view/<?php echo $project['id']; ?>" class="btn btn-white btn-sm fw-bold border-0 text-primary">
                        View Details <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<style>
.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
$(document).ready(function() {
    $('.delete-project').click(function() {
        const id = $(this).data('id');
        if (confirm('Are you sure? This will delete all flavours and builds associated with this project.')) {
            window.location.href = '<?php echo APP_URL; ?>/admin/projects/delete/' + id;
        }
    });
});
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
