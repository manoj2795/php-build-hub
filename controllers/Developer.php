<?php
class Developer extends Controller
{
    private $userModel;
    private $projectModel;
    private $buildModel;

    public function __construct()
    {
        SessionHelper::requireRole('developer');
        $this->userModel = $this->model('User');
        $this->projectModel = $this->model('Project');
        $this->buildModel = $this->model('Build');
        require_once './helpers/FileHelper.php';
    }

    public function dashboard()
    {
        // Fetch assigned projects
        $assignedProjects = $this->getAssignedProjects($_SESSION['user_id']);

        $data = [
            'active' => 'dashboard',
            'projects' => $assignedProjects,
            'recent_uploads' => [] // I'll add a method to Build model for this
        ];

        $this->view('developer/dashboard', $data);
    }

    private function getAssignedProjects($user_id)
    {
        $db = new Database();
        $db->query('SELECT p.* FROM projects p JOIN project_users pu ON p.id = pu.project_id WHERE pu.user_id = :user_id');
        $db->bind(':user_id', $user_id);
        return $db->resultSet();
    }

    public function upload()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'project_id' => $_POST['project_id'],
                'flavour_id' => $_POST['flavour_id'],
                'build_type_id' => $_POST['build_type_id'],
                'version_name' => trim($_POST['version_name']),
                'version_code' => trim($_POST['version_code']),
                'release_notes' => trim($_POST['release_notes']),
                'uploaded_by' => $_SESSION['user_id']
            ];

            // Fetch project and flavour names for path
            $project = $this->projectModel->getProjectById($data['project_id']);
            $flavours = $this->projectModel->getFlavoursByProject($data['project_id']);
            $flavourName = '';
            foreach ($flavours as $f) {
                if ($f['id'] == $data['flavour_id']) {
                    $flavourName = $f['flavour_name'];
                    break;
                }
            }

            $buildTypes = $this->buildModel->getBuildTypes();
            $buildTypeName = '';
            foreach ($buildTypes as $bt) {
                if ($bt['id'] == $data['build_type_id']) {
                    $buildTypeName = strtolower($bt['build_type']);
                    break;
                }
            }

            // Path: /uploads/projects/project-name/flavour/build-type/
            $uploadPath = UPLOAD_PATH . '/' . strtolower(str_replace(' ', '-', $project['project_name'])) . '/' . $flavourName . '/' . $buildTypeName;

            $uploadResult = FileHelper::upload($_FILES['build_file'], $uploadPath);

            if ($uploadResult['status']) {
                $data['file_name'] = $uploadResult['file_name'];
                $data['original_file_name'] = $uploadResult['original_name'];
                $data['file_path'] = $uploadResult['file_path'];
                $data['file_size'] = $uploadResult['file_size'];

                if ($this->buildModel->addBuild($data)) {
                    SessionHelper::flash('upload_message', 'Build Uploaded Successfully');
                    $this->redirect('developer/dashboard');
                } else {
                    die('Database error');
                }
            } else {
                SessionHelper::flash('upload_message', $uploadResult['error'], 'alert alert-danger');
                $this->redirect('developer/upload');
            }
        } else {
            $data = [
                'active' => 'upload',
                'projects' => $this->getAssignedProjects($_SESSION['user_id']),
                'build_types' => $this->buildModel->getBuildTypes()
            ];

            $this->view('developer/upload', $data);
        }
    }

    public function get_flavours($project_id)
    {
        $flavours = $this->projectModel->getFlavoursByProject($project_id);
        $this->json($flavours);
    }
}
