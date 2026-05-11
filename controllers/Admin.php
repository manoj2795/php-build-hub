<?php
class Admin extends Controller {
    private $userModel;
    private $projectModel;
    private $buildModel;

    public function __construct() {
        SessionHelper::requireRole('admin');
        $this->userModel = $this->model('User');
        $this->projectModel = $this->model('Project');
        $this->buildModel = $this->model('Build');
    }

    public function dashboard() {
        // Fetch stats for dashboard
        $counts = $this->projectModel->getTotalCounts();
        $recent = $this->projectModel->getRecentUploads(5);

        $data = [
            'active' => 'dashboard',
            'total_projects' => $counts['projects'],
            'total_developers' => $counts['developers'],
            'total_testers' => $counts['testers'],
            'total_builds' => $counts['builds'],
            'recent_uploads' => $recent
        ];

        $this->view('admin/dashboard', $data);
    }

    // --- USER MANAGEMENT ---
    
    public function users() {
        $users = $this->userModel->getUsers();
        
        $data = [
            'active' => 'users',
            'users' => $users
        ];

        $this->view('admin/users/index', $data);
    }

    public function add_user() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'role_id' => trim($_POST['role_id']),
                'platform' => trim($_POST['platform']),
                'status' => trim($_POST['status']),
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'roles' => $this->userModel->getRoles(),
                'active' => 'users'
            ];

            // Validation
            if (empty($data['name'])) $data['name_err'] = 'Please enter name';
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email is already taken';
                }
            }
            if (empty($data['password'])) $data['password_err'] = 'Please enter password';

            if (empty($data['name_err']) && empty($data['email_err']) && empty($data['password_err'])) {
                // Hash password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                if ($this->userModel->addUser($data)) {
                    SessionHelper::flash('user_message', 'User Added Successfully');
                    $this->redirect('admin/users');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/users/add', $data);
            }

        } else {
            $data = [
                'name' => '',
                'email' => '',
                'password' => '',
                'role_id' => '',
                'platform' => 'both',
                'status' => 'active',
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'roles' => $this->userModel->getRoles(),
                'active' => 'users'
            ];

            $this->view('admin/users/add', $data);
        }
    }

    public function edit_user($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'role_id' => trim($_POST['role_id']),
                'platform' => trim($_POST['platform']),
                'status' => trim($_POST['status']),
                'name_err' => '',
                'email_err' => '',
                'roles' => $this->userModel->getRoles(),
                'active' => 'users'
            ];

            if (empty($data['name'])) $data['name_err'] = 'Please enter name';
            if (empty($data['email'])) $data['email_err'] = 'Please enter email';

            if (empty($data['name_err']) && empty($data['email_err'])) {
                // Check if password is provided
                if (!empty($data['password'])) {
                    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                }

                if ($this->userModel->updateUser($data)) {
                    SessionHelper::flash('user_message', 'User Updated Successfully');
                    $this->redirect('admin/users');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/users/edit', $data);
            }

        } else {
            $user = $this->userModel->getUserById($id);
            
            $data = [
                'id' => $id,
                'name' => $user['name'],
                'email' => $user['email'],
                'role_id' => $user['role_id'],
                'platform' => $user['platform'],
                'status' => $user['status'],
                'name_err' => '',
                'email_err' => '',
                'roles' => $this->userModel->getRoles(),
                'active' => 'users'
            ];

            $this->view('admin/users/edit', $data);
        }
    }

    public function delete_user($id) {
        if ($this->userModel->deleteUser($id)) {
            SessionHelper::flash('user_message', 'User Removed');
            $this->redirect('admin/users');
        } else {
            die('Something went wrong');
        }
    }

    // --- PROJECT MANAGEMENT ---

    public function projects() {
        $projects = $this->projectModel->getProjects();
        
        $data = [
            'active' => 'projects',
            'projects' => $projects
        ];

        $this->view('admin/projects/index', $data);
    }

    public function add_project() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'platform' => trim($_POST['platform']),
                'status' => trim($_POST['status']),
                'created_by' => $_SESSION['user_id'],
                'name_err' => '',
                'active' => 'projects'
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter project name';
            }

            if (empty($data['name_err'])) {
                if ($this->projectModel->addProject($data)) {
                    SessionHelper::flash('project_message', 'Project Created Successfully');
                    $this->redirect('admin/projects');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/projects/add', $data);
            }

        } else {
            $data = [
                'name' => '',
                'description' => '',
                'platform' => 'both',
                'status' => 'active',
                'name_err' => '',
                'active' => 'projects'
            ];

            $this->view('admin/projects/add', $data);
        }
    }

    public function edit_project($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'platform' => trim($_POST['platform']),
                'status' => trim($_POST['status']),
                'name_err' => '',
                'active' => 'projects'
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter project name';
            }

            if (empty($data['name_err'])) {
                if ($this->projectModel->updateProject($data)) {
                    SessionHelper::flash('project_message', 'Project Updated Successfully');
                    $this->redirect('admin/projects');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/projects/edit', $data);
            }

        } else {
            $project = $this->projectModel->getProjectById($id);
            
            $data = [
                'id' => $id,
                'name' => $project['project_name'],
                'description' => $project['description'],
                'platform' => $project['platform'],
                'status' => $project['status'],
                'name_err' => '',
                'active' => 'projects'
            ];

            $this->view('admin/projects/edit', $data);
        }
    }

    public function delete_project($id) {
        if ($this->projectModel->deleteProject($id)) {
            SessionHelper::flash('project_message', 'Project Deleted');
            $this->redirect('admin/projects');
        } else {
            die('Something went wrong');
        }
    }

    // --- FLAVOUR MANAGEMENT ---

    public function flavours($project_id) {
        $project = $this->projectModel->getProjectById($project_id);
        $flavours = $this->projectModel->getFlavoursByProject($project_id);

        $data = [
            'active' => 'projects',
            'project' => $project,
            'flavours' => $flavours
        ];

        $this->view('admin/projects/flavours', $data);
    }

    public function add_flavour($project_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'project_id' => $project_id,
                'name' => trim($_POST['name']),
                'status' => 'active'
            ];

            if ($this->projectModel->addFlavour($data)) {
                SessionHelper::flash('flavour_message', 'Flavour Added');
                $this->redirect('admin/flavours/' . $project_id);
            } else {
                die('Something went wrong');
            }
        }
    }

    public function delete_flavour($id, $project_id) {
        if ($this->projectModel->deleteFlavour($id)) {
            SessionHelper::flash('flavour_message', 'Flavour Deleted');
            $this->redirect('admin/flavours/' . $project_id);
        } else {
            die('Something went wrong');
        }
    }

    // --- PROJECT ASSIGNMENTS ---

    public function assignments($project_id) {
        $project = $this->projectModel->getProjectById($project_id);
        $assignedUsers = $this->projectModel->getProjectUsers($project_id);
        $allUsers = $this->userModel->getUsers();

        $data = [
            'active' => 'projects',
            'project' => $project,
            'assigned_users' => $assignedUsers,
            'all_users' => $allUsers
        ];

        $this->view('admin/projects/assignments', $data);
    }

    public function assign_user($project_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user_id = $_POST['user_id'] ?? null;
            
            if ($user_id && $this->projectModel->assignUserToProject($project_id, $user_id, $_SESSION['user_id'])) {
                SessionHelper::flash('assignment_message', 'User Assigned');
                $this->redirect('admin/assignments/' . $project_id);
            } else {
                die('Something went wrong. Please select a user.');
            }
        }
    }

    public function remove_assignment($project_id, $user_id) {
        if ($this->projectModel->removeUserFromProject($project_id, $user_id)) {
            SessionHelper::flash('assignment_message', 'User Removed');
            $this->redirect('admin/assignments/' . $project_id);
        } else {
            die('Something went wrong');
        }
    }

    // --- BUILD MANAGEMENT ---

    public function builds() {
        $builds = $this->buildModel->getBuilds();

        $data = [
            'active' => 'builds',
            'builds' => $builds
        ];

        $this->view('admin/builds/index', $data);
    }

    public function delete_build($id) {
        if ($this->buildModel->deleteBuild($id)) {
            SessionHelper::flash('build_message', 'Build Deleted');
            $this->redirect('admin/builds');
        } else {
            die('Something went wrong');
        }
    }

    // --- ACTIVITY LOGS ---

    public function activity() {
        $logs = $this->buildModel->getActivityLogs(100);

        $data = [
            'active' => 'activity',
            'logs' => $logs
        ];

        $this->view('admin/activity', $data);
    }
}
