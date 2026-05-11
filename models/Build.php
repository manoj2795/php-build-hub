<?php
class Build {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Get all builds
    public function getBuilds() {
        $this->db->query('SELECT b.*, p.project_name, f.flavour_name, bt.build_type, u.name as uploader_name 
                          FROM builds b 
                          JOIN projects p ON b.project_id = p.id 
                          JOIN flavours f ON b.flavour_id = f.id 
                          JOIN build_types bt ON b.build_type_id = bt.id 
                          JOIN users u ON b.uploaded_by = u.id 
                          WHERE b.status = "active" 
                          ORDER BY b.uploaded_at DESC');
        return $this->db->resultSet();
    }

    // Get build by ID
    public function getBuildById($id) {
        $this->db->query('SELECT * FROM builds WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get builds by project
    public function getBuildsByProject($project_id) {
        $this->db->query('SELECT b.*, f.flavour_name, bt.build_type, u.name as uploader_name 
                          FROM builds b 
                          JOIN flavours f ON b.flavour_id = f.id 
                          JOIN build_types bt ON b.build_type_id = bt.id 
                          JOIN users u ON b.uploaded_by = u.id 
                          WHERE b.project_id = :project_id AND b.status = "active" 
                          ORDER BY b.uploaded_at DESC');
        $this->db->bind(':project_id', $project_id);
        return $this->db->resultSet();
    }

    // Add Build
    public function addBuild($data) {
        $this->db->query('INSERT INTO builds (project_id, flavour_id, build_type_id, uploaded_by, version_name, version_code, release_notes, file_name, original_file_name, file_path, file_size) 
                          VALUES (:project_id, :flavour_id, :build_type_id, :uploaded_by, :version_name, :version_code, :release_notes, :file_name, :original_file_name, :file_path, :file_size)');
        
        $this->db->bind(':project_id', $data['project_id']);
        $this->db->bind(':flavour_id', $data['flavour_id']);
        $this->db->bind(':build_type_id', $data['build_type_id']);
        $this->db->bind(':uploaded_by', $data['uploaded_by']);
        $this->db->bind(':version_name', $data['version_name']);
        $this->db->bind(':version_code', $data['version_code']);
        $this->db->bind(':release_notes', $data['release_notes']);
        $this->db->bind(':file_name', $data['file_name']);
        $this->db->bind(':original_file_name', $data['original_file_name']);
        $this->db->bind(':file_path', $data['file_path']);
        $this->db->bind(':file_size', $data['file_size']);

        return $this->db->execute();
    }

    // Delete Build (Soft delete)
    public function deleteBuild($id) {
        $this->db->query('UPDATE builds SET status = "deleted" WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Get Build Types
    public function getBuildTypes() {
        $this->db->query('SELECT * FROM build_types WHERE status = "active"');
        return $this->db->resultSet();
    }

    // Log Download
    public function logDownload($build_id, $user_id) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        // Update download count
        $this->db->query('UPDATE builds SET download_count = download_count + 1 WHERE id = :id');
        $this->db->bind(':id', $build_id);
        $this->db->execute();

        // Insert log
        $this->db->query('INSERT INTO download_logs (build_id, user_id, ip_address) VALUES (:build_id, :user_id, :ip)');
        $this->db->bind(':build_id', $build_id);
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':ip', $ip);
        return $this->db->execute();
    }

    // Get Build Activity Logs
    public function getActivityLogs($limit = 50) {
        $this->db->query('SELECT dl.*, u.name as user_name, b.original_file_name, p.project_name 
                          FROM download_logs dl 
                          JOIN users u ON dl.user_id = u.id 
                          JOIN builds b ON dl.build_id = b.id 
                          JOIN projects p ON b.project_id = p.id 
                          ORDER BY dl.downloaded_at DESC 
                          LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
