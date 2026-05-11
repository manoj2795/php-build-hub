<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Build Management</h2>
        <p class="text-muted">Monitor and manage all uploaded builds across all projects.</p>
    </div>
</div>

<?php SessionHelper::flash('build_message'); ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="fw-bold mb-0">All Builds</h5>
            </div>
            <div class="col-auto">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="buildSearch" class="form-control bg-light border-0" placeholder="Search builds...">
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="buildsTable">
                <thead class="bg-light text-muted small">
                    <tr>
                        <th class="ps-4">Project / Flavour</th>
                        <th>Version</th>
                        <th>Type</th>
                        <th>Uploaded By</th>
                        <th>Date</th>
                        <th>Downloads</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['builds'])) : ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No builds found.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['builds'] as $build) : ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo $build['project_name']; ?></div>
                                    <div class="text-muted small"><?php echo $build['flavour_name']; ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark fw-bold border">
                                        <?php echo $build['version_name']; ?> (<?php echo $build['version_code']; ?>)
                                    </span>
                                </td>
                                <td>
                                    <?php if ($build['build_type'] == 'APK') : ?>
                                        <span class="badge bg-success-subtle text-success px-2 py-1"><i class="fab fa-android me-1"></i> APK</span>
                                    <?php else : ?>
                                        <span class="badge bg-dark-subtle text-dark px-2 py-1"><i class="fab fa-apple me-1"></i> IPA</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $build['uploader_name']; ?></td>
                                <td class="small text-muted"><?php echo date('M d, Y', strtotime($build['uploaded_at'])); ?></td>
                                <td>
                                    <span class="badge bg-info-subtle text-info px-3 rounded-pill"><?php echo $build['download_count']; ?> downloads</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="<?php echo APP_URL; ?>/tester/download/<?php echo $build['id']; ?>" class="btn btn-light btn-sm rounded-2 me-2" title="Download">
                                            <i class="fas fa-download text-primary"></i>
                                        </a>
                                        <button type="button" class="btn btn-light btn-sm rounded-2 text-danger delete-build" data-id="<?php echo $build['id']; ?>" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Simple search filter
    $("#buildSearch").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#buildsTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    $('.delete-build').click(function() {
        const id = $(this).data('id');
        if (confirm('Are you sure you want to delete this build? This action cannot be undone.')) {
            window.location.href = '<?php echo APP_URL; ?>/admin/delete_build/' + id;
        }
    });
});
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
