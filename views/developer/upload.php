<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Upload New Build</h2>
        <p class="text-muted">Share your latest APK or IPA with the testing team.</p>
    </div>
</div>

<?php SessionHelper::flash('upload_message'); ?>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="<?php echo APP_URL; ?>/developer/upload" method="POST" enctype="multipart/form-data" id="uploadForm">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="project_id" class="form-label fw-semibold">Project</label>
                            <select name="project_id" id="project_id" class="form-select bg-light" required>
                                <option value="">-- Select Project --</option>
                                <?php foreach ($data['projects'] as $project) : ?>
                                    <option value="<?php echo $project['id']; ?>"><?php echo $project['project_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="flavour_id" class="form-label fw-semibold">Flavour</label>
                            <select name="flavour_id" id="flavour_id" class="form-select bg-light" required disabled>
                                <option value="">-- Select Project First --</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="build_type_id" class="form-label fw-semibold">Build Type</label>
                            <select name="build_type_id" id="build_type_id" class="form-select bg-light" required>
                                <?php foreach ($data['build_types'] as $type) : ?>
                                    <option value="<?php echo $type['id']; ?>"><?php echo $type['build_type']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="version_name" class="form-label fw-semibold">Version Name</label>
                            <input type="text" name="version_name" id="version_name" class="form-control bg-light" placeholder="e.g. 1.0.2" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="version_code" class="form-label fw-semibold">Version Code</label>
                            <input type="text" name="version_code" id="version_code" class="form-control bg-light" placeholder="e.g. 102" required>
                        </div>
                        <div class="col-md-6">
                            <label for="build_file" class="form-label fw-semibold">Build File (APK/IPA)</label>
                            <input type="file" name="build_file" id="build_file" class="form-control bg-light" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="release_notes" class="form-label fw-semibold">Release Notes</label>
                        <textarea name="release_notes" id="release_notes" rows="4" class="form-control bg-light" placeholder="What's new in this build?"></textarea>
                    </div>

                    <div class="progress mb-4 d-none" id="uploadProgress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3 shadow-sm">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Upload Build
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Dynamic Flavour Loading
    $('#project_id').change(function() {
        const projectId = $(this).val();
        const flavourSelect = $('#flavour_id');
        
        if (projectId) {
            flavourSelect.prop('disabled', true).html('<option>Loading...</option>');
            
            $.get('<?php echo APP_URL; ?>/developer/get_flavours/' + projectId, function(data) {
                let html = '<option value="">-- Select Flavour --</option>';
                data.forEach(function(flavour) {
                    html += `<option value="${flavour.id}">${flavour.flavour_name}</option>`;
                });
                flavourSelect.html(html).prop('disabled', false);
            });
        } else {
            flavourSelect.html('<option value="">-- Select Project First --</option>').prop('disabled', true);
        }
    });

    // File Upload Validation
    $('#build_file').change(function() {
        const file = this.files[0];
        const buildType = $('#build_type_id option:selected').text();
        
        if (file) {
            const ext = file.name.split('.').pop().toLowerCase();
            if (buildType === 'APK' && ext !== 'apk') {
                alert('Please select an APK file for Android build type');
                this.value = '';
            } else if (buildType === 'IPA' && ext !== 'ipa') {
                alert('Please select an IPA file for iOS build type');
                this.value = '';
            }
        }
    });
});
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
