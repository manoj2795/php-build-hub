<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <a href="<?php echo APP_URL; ?>/admin/projects" class="btn btn-light rounded-pill shadow-sm mb-3">
            <i class="fas fa-arrow-left me-2"></i> Back to Projects
        </a>
        <h2 class="fw-bold">Manage Flavours: <?php echo $data['project']['project_name']; ?></h2>
        <p class="text-muted">Define different environments or versions for this project (e.g. Dev, QA, Staging).</p>
    </div>
</div>

<?php SessionHelper::flash('flavour_message'); ?>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Add New Flavour</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo APP_URL; ?>/admin/add_flavour/<?php echo $data['project']['id']; ?>" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold">Flavour Name</label>
                        <input type="text" name="name" id="name" class="form-control bg-light" placeholder="e.g. staging" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary fw-bold">
                            <i class="fas fa-plus me-2"></i> Add Flavour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Existing Flavours</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4">Flavour Name</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['flavours'])) : ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">No flavours added yet.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($data['flavours'] as $flavour) : ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold"><?php echo $flavour['flavour_name']; ?></td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success px-3 rounded-pill small">Active</span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button type="button" class="btn btn-light btn-sm text-danger delete-flavour" data-id="<?php echo $flavour['id']; ?>">
                                                <i class="fas fa-trash-alt"></i>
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
    $('.delete-flavour').click(function() {
        const id = $(this).data('id');
        if (confirm('Are you sure you want to delete this flavour?')) {
            window.location.href = '<?php echo APP_URL; ?>/admin/delete_flavour/' + id + '/<?php echo $data['project']['id']; ?>';
        }
    });
});
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
