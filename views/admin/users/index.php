<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">User Management</h2>
        <p class="text-muted">Manage system users, roles, and permissions.</p>
    </div>
    <a href="<?php echo APP_URL; ?>/admin/users/add" class="btn btn-primary btn-lg rounded-3 shadow-sm px-4">
        <i class="fas fa-user-plus me-2"></i> Add New User
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="usersTable">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Platform</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['users'] as $user) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-light text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                    </div>
                                    <div class="fw-semibold"><?php echo $user['name']; ?></div>
                                </div>
                            </td>
                            <td><?php echo $user['email']; ?></td>
                            <td>
                                <span class="badge <?php 
                                    echo $user['role_name'] == 'admin' ? 'bg-danger' : ($user['role_name'] == 'developer' ? 'bg-primary' : 'bg-info'); 
                                ?> rounded-pill px-3">
                                    <?php echo ucfirst($user['role_name']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="text-muted text-uppercase small"><?php echo $user['platform']; ?></span>
                            </td>
                            <td>
                                <?php if ($user['status'] == 'active') : ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 rounded-pill">Active</span>
                                <?php else : ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 rounded-pill">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="<?php echo APP_URL; ?>/admin/users/edit/<?php echo $user['id']; ?>" class="btn btn-light btn-sm rounded-2 me-2 shadow-sm" title="Edit">
                                        <i class="fas fa-edit text-primary"></i>
                                    </a>
                                    <button type="button" class="btn btn-light btn-sm rounded-2 shadow-sm delete-user" data-id="<?php echo $user['id']; ?>" title="Delete">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.delete-user').click(function() {
        const id = $(this).data('id');
        if (confirm('Are you sure you want to delete this user?')) {
            window.location.href = '<?php echo APP_URL; ?>/admin/users/delete/' + id;
        }
    });
});
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
