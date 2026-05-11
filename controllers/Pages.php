<?php
class Pages extends Controller {
    public function __construct() {
        // Redirect to login if not logged in
        if (!SessionHelper::isLoggedIn()) {
            $this->redirect('auth/login');
        } else {
            // Redirect based on role
            $role = SessionHelper::getUserRole();
            if ($role === 'admin') {
                $this->redirect('admin/dashboard');
            } elseif ($role === 'developer') {
                $this->redirect('developer/dashboard');
            } else {
                $this->redirect('tester/dashboard');
            }
        }
    }

    public function index() {
        // This won't be reached due to constructor redirect
    }

    public function unauthorized() {
        $this->view('pages/unauthorized');
    }
}
