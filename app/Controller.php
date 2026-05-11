<?php
/**
 * Base Controller
 * Loads the models and views
 */
class Controller {
    // Load model
    public function model($model) {
        // Require model file
        require_once APPROOT . '/models/' . $model . '.php';

        // Instantiate model
        return new $model();
    }

    // Load view
    public function view($view, $data = []) {
        // Check for view file
        if (file_exists(APPROOT . '/views/' . $view . '.php')) {
            require_once APPROOT . '/views/' . $view . '.php';
        } else {
            // View does not exist
            die('View does not exist');
        }
    }

    // Redirect helper
    public function redirect($url) {
        header('location: ' . APP_URL . '/' . $url);
        exit;
    }

    // JSON response helper
    public function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
