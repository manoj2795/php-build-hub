<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <a href="<?php echo APP_URL; ?>/tester/dashboard" class="btn btn-light rounded-pill shadow-sm mb-3">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <h2 class="fw-bold"><?php echo $data['project'] ? 'Builds for ' . $data['project']['project_name'] : 'All Available Builds'; ?></h2>
        <p class="text-muted">Download and test the latest versions.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="input-group shadow-sm">
            <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
            <input type="text" id="buildSearch" class="form-control border-0 py-2" placeholder="Search builds by version, flavour or uploader...">
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small">
                    <tr>
                        <th class="ps-4">Project / Flavour</th>
                        <th>Version</th>
                        <th>Type</th>
                        <th>Uploaded By</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Download</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['builds'])) : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                                <p class="text-muted">No builds available for this project.</p>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['builds'] as $build) : ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo $build['project_name'] ?? ($data['project']['project_name'] ?? ''); ?></div>
                                    <div class="text-muted small"><?php echo $build['flavour_name']; ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 rounded-pill fw-bold">
                                        <?php echo $build['version_name']; ?> (<?php echo $build['version_code']; ?>)
                                    </span>
                                </td>
                                <td>
                                    <?php if ($build['build_type'] == 'APK') : ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 rounded-pill">
                                            <i class="fab fa-android me-1"></i> APK
                                        </span>
                                    <?php else : ?>
                                        <span class="badge bg-dark-subtle text-dark border border-dark-subtle px-3 rounded-pill">
                                            <i class="fab fa-apple me-1"></i> IPA
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $build['uploader_name']; ?></td>
                                <td class="small text-muted"><?php echo date('M d, Y', strtotime($build['uploaded_at'])); ?></td>
                                <td class="text-end pe-4">
                                    <a href="<?php echo APP_URL; ?>/tester/download/<?php echo $build['id']; ?>" class="btn btn-primary rounded-3 px-4 fw-bold shadow-sm">
                                        <i class="fas fa-download me-2"></i> Download
                                    </a>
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
    // Search builds
    $("#buildSearch").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("table tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
