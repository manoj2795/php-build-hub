<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <a href="<?php echo APP_URL; ?>/admin/projects" class="btn btn-light rounded-pill shadow-sm mb-3">
            <i class="fas fa-arrow-left me-2"></i> Back to Projects
        </a>
        <h2 class="fw-bold">Project Assignments: <?php echo $data['project']['project_name']; ?></h2>
        <p class="text-muted">Assign developers and testers to this project.</p>
    </div>
</div>

<?php SessionHelper::flash('assignment_message'); ?>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Assign New User</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo APP_URL; ?>/admin/assign_user/<?php echo $data['project']['id']; ?>" method="POST">
                    <div class="mb-3">
                        <label for="user_id" class="form-label small fw-bold">Select User</label>
                        <select name="user_id" id="user_id" class="form-select bg-light" required>
                            <option value="">-- Choose User --</option>
                            <?php foreach ($data['all_users'] as $user) : ?>
                                <?php if ($user['role_name'] != 'admin') : ?>
                                    <option value="<?php echo $user['id']; ?>"><?php echo $user['name']; ?> (<?php echo ucfirst($user['role_name']); ?>)</option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary fw-bold">
                            <i class="fas fa-user-plus me-2"></i> Assign User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Currently Assigned Users</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Role</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['assigned_users'])) : ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">No users assigned to this project.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($data['assigned_users'] as $user) : ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold"><?php echo $user['name']; ?></td>
                                        <td>
                                            <span class="badge <?php echo $user['role_name'] == 'developer' ? 'bg-primary' : 'bg-info'; ?> rounded-pill px-3 small">
                                                <?php echo ucfirst($user['role_name']); ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button type="button" class="btn btn-light btn-sm text-danger remove-assignment" data-id="<?php echo $user['user_id']; ?>">
                                                <i class="fas fa-user-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.remove-assignment').click(function() {
        const id = $(this).data('id');
        if (confirm('Are you sure you want to remove this user from the project?')) {
            window.location.href = '<?php echo APP_URL; ?>/admin/remove_assignment/<?php echo $data['project']['id']; ?>/' + id;
        }
    });
});
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
