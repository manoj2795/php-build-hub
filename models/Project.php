<?php
class Project {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Get all projects
    public function getProjects() {
        $this->db->query('SELECT p.*, u.name as creator_name 
                          FROM projects p 
                          LEFT JOIN users u ON p.created_by = u.id 
                          ORDER BY p.created_at DESC');
        return $this->db->resultSet();
    }

    // Get project by ID
    public function getProjectById($id) {
        $this->db->query('SELECT * FROM projects WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Add Project
    public function addProject($data) {
        $this->db->query('INSERT INTO projects (project_name, description, platform, status, created_by) VALUES (:name, :desc, :platform, :status, :created_by)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':desc', $data['description']);
        $this->db->bind(':platform', $data['platform']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':created_by', $data['created_by']);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    // Update Project
    public function updateProject($data) {
        $this->db->query('UPDATE projects SET project_name = :name, description = :desc, platform = :platform, status = :status WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':desc', $data['description']);
        $this->db->bind(':platform', $data['platform']);
        $this->db->bind(':status', $data['status']);

        return $this->db->execute();
    }

    // Delete Project
    public function deleteProject($id) {
        $this->db->query('DELETE FROM projects WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // --- FLAVOURS ---

    public function getFlavoursByProject($project_id) {
        $this->db->query('SELECT * FROM flavours WHERE project_id = :project_id ORDER BY flavour_name ASC');
        $this->db->bind(':project_id', $project_id);
        return $this->db->resultSet();
    }

    public function addFlavour($data) {
        $this->db->query('INSERT INTO flavours (project_id, flavour_name, status) VALUES (:project_id, :name, :status)');
        $this->db->bind(':project_id', $data['project_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':status', $data['status']);
        return $this->db->execute();
    }

    public function updateFlavour($data) {
        $this->db->query('UPDATE flavours SET flavour_name = :name, status = :status WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':status', $data['status']);
        return $this->db->execute();
    }

    public function deleteFlavour($id) {
        $this->db->query('DELETE FROM flavours WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // --- ASSIGNMENTS ---

    public function getProjectUsers($project_id) {
        $this->db->query('SELECT pu.*, u.name, u.email, r.role_name 
                          FROM project_users pu 
                          JOIN users u ON pu.user_id = u.id 
                          JOIN roles r ON u.role_id = r.id 
                          WHERE pu.project_id = :project_id');
        $this->db->bind(':project_id', $project_id);
        return $this->db->resultSet();
    }

    public function assignUserToProject($project_id, $user_id, $assigned_by) {
        $this->db->query('INSERT IGNORE INTO project_users (project_id, user_id, assigned_by) VALUES (:project_id, :user_id, :assigned_by)');
        $this->db->bind(':project_id', $project_id);
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':assigned_by', $assigned_by);
        return $this->db->execute();
    }

    public function removeUserFromProject($project_id, $user_id) {
        $this->db->query('DELETE FROM project_users WHERE project_id = :project_id AND user_id = :user_id');
        $this->db->bind(':project_id', $project_id);
        $this->db->bind(':user_id', $user_id);
        return $this->db->execute();
    }

    // Get Total Counts
    public function getTotalCounts() {
        $counts = [];
        
        // Total Projects
        $this->db->query('SELECT COUNT(*) as total FROM projects');
        $counts['projects'] = $this->db->single()['total'];
        
        // Total Users by Role
        $this->db->query('SELECT COUNT(*) as total FROM users u JOIN roles r ON u.role_id = r.id WHERE r.role_name = "developer"');
        $counts['developers'] = $this->db->single()['total'];
        
        $this->db->query('SELECT COUNT(*) as total FROM users u JOIN roles r ON u.role_id = r.id WHERE r.role_name = "tester"');
        $counts['testers'] = $this->db->single()['total'];
        
        // Total Builds
        $this->db->query('SELECT COUNT(*) as total FROM builds WHERE status = "active"');
        $counts['builds'] = $this->db->single()['total'];
        
        return $counts;
    }

    // Get Recent Uploads
    public function getRecentUploads($limit = 5) {
        $this->db->query('SELECT b.*, p.project_name, u.name as developer_name, bt.build_type 
                          FROM builds b 
                          JOIN projects p ON b.project_id = p.id 
                          JOIN users u ON b.uploaded_by = u.id 
                          JOIN build_types bt ON b.build_type_id = bt.id 
                          WHERE b.status = "active" 
                          ORDER BY b.uploaded_at DESC 
                          LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
