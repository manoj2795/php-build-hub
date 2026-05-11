<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold mb-0">Build Activity Logs</h2>
        <p class="text-muted">Track who is downloading which builds and when.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Project</th>
                        <th>Build File</th>
                        <th>IP Address</th>
                        <th class="text-end pe-4">Downloaded At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['logs'])) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No download activity recorded yet.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['logs'] as $log) : ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo $log['user_name']; ?></div>
                                </td>
                                <td><?php echo $log['project_name']; ?></td>
                                <td>
                                    <span class="text-primary small fw-semibold"><?php echo $log['original_file_name']; ?></span>
                                </td>
                                <td>
                                    <code class="small text-muted"><?php echo $log['ip_address']; ?></code>
                                </td>
                                <td class="text-end pe-4 small text-muted">
                                    <?php echo date('M d, Y H:i:s', strtotime($log['downloaded_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
