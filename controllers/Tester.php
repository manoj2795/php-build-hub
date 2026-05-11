<?php
class Tester extends Controller {
    private $userModel;
    private $projectModel;
    private $buildModel;

    public function __construct() {
        SessionHelper::requireRole('tester');
        $this->userModel = $this->model('User');
        $this->projectModel = $this->model('Project');
        $this->buildModel = $this->model('Build');
    }

    public function dashboard() {
        $assignedProjects = $this->getAssignedProjects($_SESSION['user_id']);
        
        $data = [
            'active' => 'dashboard',
            'projects' => $assignedProjects,
            'latest_builds' => [] // I'll add a method for this
        ];

        $this->view('tester/dashboard', $data);
    }

    private function getAssignedProjects($user_id) {
        $db = new Database();
        $db->query('SELECT p.* FROM projects p JOIN project_users pu ON p.id = pu.project_id WHERE pu.user_id = :user_id');
        $db->bind(':user_id', $user_id);
        return $db->resultSet();
    }

    public function builds($project_id = null) {
        if ($project_id) {
            $builds = $this->buildModel->getBuildsByProject($project_id);
            $project = $this->projectModel->getProjectById($project_id);
        } else {
            // Get all builds for all assigned projects
            $builds = $this->getAllAssignedBuilds($_SESSION['user_id']);
            $project = null;
        }

        $data = [
            'active' => 'builds',
            'builds' => $builds,
            'project' => $project
        ];

        $this->view('tester/builds', $data);
    }

    private function getAllAssignedBuilds($user_id) {
        $db = new Database();
        $db->query('SELECT b.*, p.project_name, f.flavour_name, bt.build_type, u.name as uploader_name 
                    FROM builds b 
                    JOIN projects p ON b.project_id = p.id 
                    JOIN project_users pu ON p.id = pu.project_id 
                    JOIN flavours f ON b.flavour_id = f.id 
                    JOIN build_types bt ON b.build_type_id = bt.id 
                    JOIN users u ON b.uploaded_by = u.id 
                    WHERE pu.user_id = :user_id AND b.status = "active" 
                    ORDER BY b.uploaded_at DESC');
        $db->bind(':user_id', $user_id);
        return $db->resultSet();
    }

    public function download($build_id) {
        $build = $this->buildModel->getBuildById($build_id);
        if ($build) {
            // Log download
            $this->buildModel->logDownload($build_id, $_SESSION['user_id']);
            
            // Serve file
            $filePath = $build['file_path'];
            if (file_exists($filePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $build['original_file_name'] . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filePath));
                readfile($filePath);
                exit;
            } else {
                die('File not found');
            }
        }
    }
}
