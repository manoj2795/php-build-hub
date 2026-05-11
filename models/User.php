<?php
class User
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Find user by email
    public function findUserByEmail($email)
    {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if ($this->db->rowCount() > 0) {
            return $row;
        } else {
            return false;
        }
    }

    // Login User
    public function login($email, $password)
    {
        $row = $this->findUserByEmail($email);

        if ($row === false) {
            return false;
        }

        $hashed_password = $row['password'];
        if ($password == $hashed_password) {
            return $row;
        } else {
            return false;
        }
    }

    // Get User by ID
    public function getUserById($id)
    {
        $this->db->query('SELECT u.*, r.role_name 
                          FROM users u 
                          JOIN roles r ON u.role_id = r.id 
                          WHERE u.id = :id');
        $this->db->bind(':id', $id);

        return $this->db->single();
    }

    // Log Login Attempt
    public function logLogin($user_id, $status = 'success')
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

        $this->db->query('INSERT INTO login_logs (user_id, ip_address, user_agent, login_status) VALUES (:user_id, :ip, :ua, :status)');
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':ip', $ip);
        $this->db->bind(':ua', $ua);
        $this->db->bind(':status', $status);
        $this->db->execute();

        // Update last login
        if ($status === 'success') {
            $this->db->query('UPDATE users SET last_login = NOW() WHERE id = :id');
            $this->db->bind(':id', $user_id);
            $this->db->execute();
        }
    }

    // Get all users
    public function getUsers()
    {
        $this->db->query('SELECT u.*, r.role_name 
                          FROM users u 
                          JOIN roles r ON u.role_id = r.id 
                          ORDER BY u.created_at DESC');
        return $this->db->resultSet();
    }

    // Get roles
    public function getRoles()
    {
        $this->db->query('SELECT * FROM roles');
        return $this->db->resultSet();
    }

    // Add User
    public function addUser($data)
    {
        $this->db->query('INSERT INTO users (name, email, password, role_id, platform, status) VALUES (:name, :email, :password, :role_id, :platform, :status)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':role_id', $data['role_id']);
        $this->db->bind(':platform', $data['platform']);
        $this->db->bind(':status', $data['status']);

        return $this->db->execute();
    }

    // Update User
    public function updateUser($data)
    {
        if (!empty($data['password'])) {
            $this->db->query('UPDATE users SET name = :name, email = :email, password = :password, role_id = :role_id, platform = :platform, status = :status WHERE id = :id');
            $this->db->bind(':password', $data['password']);
        } else {
            $this->db->query('UPDATE users SET name = :name, email = :email, role_id = :role_id, platform = :platform, status = :status WHERE id = :id');
        }

        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':role_id', $data['role_id']);
        $this->db->bind(':platform', $data['platform']);
        $this->db->bind(':status', $data['status']);

        return $this->db->execute();
    }

    // Delete User
    public function deleteUser($id)
    {
        $this->db->query('DELETE FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
